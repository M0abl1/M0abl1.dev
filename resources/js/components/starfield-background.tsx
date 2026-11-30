import GravityStars from "@/components/ui/gravity-stars";
import { useEffect, useRef, useState } from "react";

type Theme = "dark" | "light";

const readTheme = (): Theme =>
  document.documentElement.classList.contains("dark") ? "dark" : "light";

/**
 * Fundo global do site: um céu estrelado fixo atrás de todo o conteúdo Blade.
 *
 * O conteúdo da página fica por cima do canvas, então os eventos de ponteiro
 * nunca chegam ao host do GravityStars. Por isso eles são capturados na janela
 * e reenviados ao host (eventos sintéticos não borbulham, então não há loop).
 */
export default function StarfieldBackground() {
  const wrapperRef = useRef<HTMLDivElement>(null);
  const [theme, setTheme] = useState<Theme>(readTheme);

  // Acompanha o botão de tema (classe `dark` no <html>).
  useEffect(() => {
    const observer = new MutationObserver(() => setTheme(readTheme()));
    observer.observe(document.documentElement, {
      attributes: true,
      attributeFilter: ["class"],
    });
    return () => observer.disconnect();
  }, []);

  useEffect(() => {
    const host = wrapperRef.current?.firstElementChild;
    if (!host) {
      return;
    }

    const forwardMove = (event: PointerEvent) => {
      host.dispatchEvent(
        new PointerEvent("pointermove", {
          clientX: event.clientX,
          clientY: event.clientY,
          pointerType: event.pointerType,
        }),
      );
    };
    const forwardLeave = () => {
      host.dispatchEvent(new PointerEvent("pointerleave"));
    };

    window.addEventListener("pointermove", forwardMove, { passive: true });
    window.addEventListener("pointercancel", forwardLeave);
    document.documentElement.addEventListener("pointerleave", forwardLeave);
    window.addEventListener("blur", forwardLeave);

    return () => {
      window.removeEventListener("pointermove", forwardMove);
      window.removeEventListener("pointercancel", forwardLeave);
      document.documentElement.removeEventListener("pointerleave", forwardLeave);
      window.removeEventListener("blur", forwardLeave);
    };
  }, []);

  const isDark = theme === "dark";

  return (
    <div ref={wrapperRef} className="h-full w-full">
      <GravityStars
        className="h-full w-full"
        color={isDark ? "oklch(0.93 0.012 230)" : "oklch(0.42 0.04 250)"}
        connectDistance={120}
        count={240}
        tint={isDark ? 0.65 : 0}
        glow={isDark ? 5.5 : 3}
        twinkle={isDark ? 0.55 : 0.3}
      />
    </div>
  );
}
