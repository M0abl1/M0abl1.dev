<section id="formacao" class="mx-auto w-full max-w-6xl px-5 py-24 md:px-8">
    <p class="eyebrow">Formação</p>
    <h2 class="mt-4 text-3xl font-semibold tracking-tight md:text-4xl">Engenharia, pesquisa e prática</h2>

    <div class="mt-12 grid gap-4 lg:grid-cols-2">
        <div class="panel p-6 md:p-8">
            <h3 class="font-mono text-xs uppercase tracking-[0.18em] text-muted">
                <i class="fas fa-graduation-cap mr-2 text-accent"></i> Graduação
            </h3>
            @foreach($dados['educacao'] as $edu)
                <div class="mt-6">
                    <p class="text-2xl font-semibold tracking-tight">{{ $edu['curso'] }}</p>
                    <p class="mt-1 text-muted">{{ $edu['instituicao'] }}</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="chip">{{ $edu['periodo'] }}</span>
                        <span class="chip border-accent/40 text-accent"><i class="fas fa-check text-[10px]"></i> {{ $edu['status'] }}</span>
                    </div>
                </div>
            @endforeach

            <div class="mt-8 border-t border-border pt-6">
                <p class="font-mono text-xs uppercase tracking-[0.18em] text-warm">
                    <i class="fas fa-circle-check mr-2"></i>{{ $dados['pesquisa']['titulo'] }}
                </p>
                <p class="mt-3 leading-relaxed text-foreground">{{ $dados['pesquisa']['texto'] }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="chip"><i class="devicon-python-plain colored"></i> Python</span>
                    <span class="chip"><i class="devicon-opencv-plain colored"></i> OpenCV</span>
                    <span class="chip"><i class="fas fa-hand text-[11px]"></i> MediaPipe</span>
                </div>
            </div>
        </div>

        <div class="panel p-6 md:p-8">
            <h3 class="font-mono text-xs uppercase tracking-[0.18em] text-muted">
                <i class="fas fa-rocket mr-2 text-warm"></i> Destaques
            </h3>
            <ul class="mt-6 space-y-5">
                <li class="flex gap-4">
                    <i class="devicon-react-original colored mt-0.5 text-xl"></i>
                    <span class="text-muted">Sistemas web completos de estoque, ponto, manutenção e finanças, com <strong class="font-medium text-foreground">Firebase</strong>, FastAPI e Laravel.</span>
                </li>
                <li class="flex gap-4">
                    <i class="devicon-godot-plain colored mt-0.5 text-xl"></i>
                    <span class="text-muted">Jogos independentes com <strong class="font-medium text-foreground">Godot Engine</strong>, como o Jogo do Folclore.</span>
                </li>
                <li class="flex gap-4">
                    <i class="devicon-docker-plain colored mt-0.5 text-xl"></i>
                    <span class="text-muted">Deploy com <strong class="font-medium text-foreground">Docker</strong>, Cloudflare e Vercel, com CI e releases no GitHub Actions.</span>
                </li>
                <li class="flex gap-4">
                    <i class="devicon-go-plain colored mt-0.5 text-xl"></i>
                    <span class="text-muted">Ferramentas próprias em <strong class="font-medium text-foreground">Go</strong>, com app Android em Kotlin, e automações em Python.</span>
                </li>
            </ul>
        </div>
    </div>
</section>
