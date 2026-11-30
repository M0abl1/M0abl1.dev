import { StrictMode } from "react";
import { createRoot } from "react-dom/client";
import StarfieldBackground from "@/components/starfield-background";

const starfieldRoot = document.getElementById("starfield-root");

if (starfieldRoot) {
  createRoot(starfieldRoot).render(
    <StrictMode>
      <StarfieldBackground />
    </StrictMode>,
  );
}
