<section id="projetos" class="mx-auto w-full max-w-6xl px-5 py-24 md:px-8">
    <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
        <div>
            <p class="eyebrow">Projetos</p>
            <h2 class="mt-4 text-3xl font-semibold tracking-tight md:text-4xl">Do painel de gestão ao jogo 2D</h2>
            <p class="mt-3 font-mono text-sm text-muted">
                {{ $dados['resumo_github']['projetos'] }} repositórios públicos ·
                {{ $dados['resumo_github']['linguagens'] }} linguagens ·
                {{ $dados['resumo_github']['ferramentas'] }} ferramentas
            </p>
        </div>
        <a href="https://{{ $dados['contato']['github'] }}?tab=repositories" target="_blank" rel="noopener"
           class="link-underline self-start font-mono text-sm text-muted hover:text-foreground sm:self-auto">
            todos os repositórios <i class="fas fa-arrow-right ml-1 text-xs"></i>
        </a>
    </div>

    <ul class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($dados['projetos'] as $projeto)
            @php
                $visiveis = array_slice($projeto['tags'], 0, 5);
                $resto = count($projeto['tags']) - count($visiveis);
            @endphp
            <li class="panel group relative flex flex-col p-6 transition duration-300 hover:-translate-y-0.5 hover:border-accent/50 hover:bg-surface-strong">

                <div class="flex items-start justify-between gap-4">
                    <span class="flex size-12 items-center justify-center rounded-xl border border-border bg-background/60 text-2xl">
                        <i class="{{ $projeto['icone'] }}"></i>
                    </span>
                    <span class="chip">{{ $projeto['tipo'] }}</span>
                </div>

                <h3 class="mt-6 text-lg font-semibold tracking-tight">
                    {{-- O link principal cobre o card inteiro. --}}
                    <a href="https://{{ $dados['contato']['github'] }}/{{ $projeto['repo'] }}" target="_blank" rel="noopener"
                       class="flex items-center gap-2 after:absolute after:inset-0 after:rounded-2xl focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:outline-ring">
                        {{ $projeto['nome'] }}
                        <i class="fas fa-arrow-up-right-from-square text-xs text-muted opacity-0 transition group-hover:translate-x-0.5 group-hover:text-accent group-hover:opacity-100"></i>
                    </a>
                </h3>
                <p class="mt-1 font-mono text-xs text-muted">M0abl1/{{ $projeto['repo'] }}</p>

                <p class="mt-4 flex-1 text-sm leading-relaxed text-muted">{{ $projeto['descricao'] }}</p>

                <p class="mt-6 flex flex-wrap gap-x-3 gap-y-1 font-mono text-xs text-accent">
                    @foreach($visiveis as $tech)
                        <span>{{ $tech }}</span>
                    @endforeach
                    @if($resto > 0)
                        <span class="text-muted" title="{{ implode(', ', array_slice($projeto['tags'], 5)) }}">+{{ $resto }}</span>
                    @endif
                </p>

                @isset($projeto['demo'])
                    <a href="{{ $projeto['demo'] }}" target="_blank" rel="noopener"
                       class="relative z-10 mt-5 inline-flex min-h-11 items-center gap-2 self-start rounded-full border border-border px-4 font-mono text-xs text-foreground transition hover:-translate-y-0.5 hover:border-accent/60">
                        <span class="size-1.5 rounded-full bg-accent"></span> ver online
                    </a>
                @endisset
            </li>
        @endforeach
    </ul>
</section>
