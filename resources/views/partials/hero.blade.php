<section id="topo" class="mx-auto flex min-h-svh w-full max-w-6xl flex-col justify-center px-5 pb-16 pt-28 md:px-8">
    <div class="grid items-end gap-12 lg:grid-cols-[1.4fr_1fr]">

        <div data-enter>
            <p class="eyebrow">{{ $dados['subtitulo'] }}</p>

            <h1 class="mt-6 text-5xl font-semibold leading-[1.02] tracking-tight text-balance sm:text-6xl md:text-7xl">
                {{ $dados['nome_curto'] }}
                <span class="block text-muted">{{ $dados['cargo'] }}.</span>
            </h1>

            <p class="mt-6 max-w-xl text-lg leading-relaxed text-muted text-pretty">
                {{ $dados['chamada'] }}
            </p>

            <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                <a href="#projetos" class="btn-primary">
                    Ver projetos <i class="fas fa-arrow-down text-xs"></i>
                </a>
                <a href="https://{{ $dados['contato']['github'] }}" target="_blank" rel="noopener" class="btn-ghost">
                    <i class="fab fa-github"></i> Abrir o GitHub
                </a>
            </div>
        </div>

        <aside data-enter class="panel p-6 md:p-7">
            <p class="font-mono text-xs uppercase tracking-[0.18em] text-warm">
                <i class="fas fa-circle-check mr-2"></i>{{ $dados['pesquisa']['titulo'] }}
            </p>
            <p class="mt-3 text-base leading-relaxed text-foreground">
                {{ $dados['pesquisa']['texto'] }}
            </p>

            <div class="mt-6 border-t border-border pt-6">
                <p class="text-sm leading-relaxed text-muted">{{ $dados['resumo'] }}</p>
            </div>

            <div class="mt-6 flex flex-wrap gap-2">
                <span class="chip"><i class="devicon-laravel-original colored"></i> Laravel</span>
                <span class="chip"><i class="devicon-fastapi-plain colored"></i> FastAPI</span>
                <span class="chip"><i class="devicon-nextjs-plain"></i> Next.js</span>
                <span class="chip"><i class="devicon-firebase-plain colored"></i> Firebase</span>
                <span class="chip"><i class="devicon-go-plain colored"></i> Go</span>
                <span class="chip"><i class="devicon-godot-plain colored"></i> Godot</span>
            </div>
        </aside>

    </div>
</section>
