<!DOCTYPE html>
<html lang="pt-BR" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $dados['nome_curto'] }} · {{ $dados['cargo'] }}</title>
    <meta name="description" content="{{ $dados['nome_curto'] }}, {{ strtolower($dados['cargo']) }}. {{ $dados['chamada'] }}">
    <meta name="theme-color" content="#0b0e17">

    @php($siteUrl = rtrim(config('app.url'), '/'))
    <link rel="canonical" href="{{ $siteUrl }}/">
    <link rel="icon" href="/favicon.ico">

    <meta property="og:type" content="profile">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:site_name" content="m0abl1.dev">
    <meta property="og:title" content="{{ $dados['nome_curto'] }} · {{ $dados['cargo'] }}">
    <meta property="og:description" content="{{ $dados['chamada'] }}">
    <meta property="og:url" content="{{ $siteUrl }}/">
    <meta property="og:image" content="{{ $siteUrl }}/og-image.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $dados['nome_curto'] }} · {{ $dados['cargo'] }}">
    <meta name="twitter:card" content="summary_large_image">

    <script type="application/ld+json" nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $dados['nome'],
            'jobTitle' => $dados['cargo'],
            'url' => $siteUrl.'/',
            'sameAs' => [
                'https://'.$dados['contato']['github'],
                'https://'.$dados['contato']['linkedin'],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>

    {{-- Tema: escuro por padrão (é onde o céu de estrelas aparece melhor); respeita a escolha salva. --}}
    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
        if (localStorage.theme === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@v2.16.0/devicon.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.tsx'])
</head>
<body class="min-h-svh">

    {{-- Fundo: GravityStars (React), fixo atrás de todo o conteúdo. --}}
    <div id="starfield-root" class="pointer-events-none fixed inset-0 -z-10" aria-hidden="true"></div>

    <a href="#conteudo-principal"
       class="fixed left-4 top-4 z-[100] -translate-y-24 rounded-full bg-accent px-5 py-3 font-medium text-accent-foreground shadow-xl transition-transform focus:translate-y-0">
        Pular para o conteúdo principal
    </a>

    @yield('content')

    <footer class="mx-auto mt-24 w-full max-w-6xl px-5 pb-10 md:px-8">
        <div class="flex flex-col items-start justify-between gap-4 border-t border-border pt-8 text-sm text-muted sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} {{ $dados['nome'] }}. Feito com Laravel, Tailwind e React.</p>
            <a href="https://{{ $dados['contato']['github'] }}/M0abl1.dev" target="_blank" rel="noopener"
               class="link-underline font-mono text-xs hover:text-foreground">
                código-fonte deste site <i class="fas fa-arrow-up-right-from-square ml-1 text-[10px]"></i>
            </a>
        </div>
    </footer>

</body>
</html>
