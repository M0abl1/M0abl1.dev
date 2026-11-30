<section id="stack" class="mx-auto w-full max-w-6xl px-5 py-24 md:px-8">
    <p class="eyebrow">Stack</p>
    <h2 class="mt-4 text-3xl font-semibold tracking-tight md:text-4xl">Ferramentas dos meus repositórios</h2>
    <p class="mt-3 max-w-xl text-sm text-muted">
        Tiradas das linguagens e dependências de cada projeto no GitHub. O número mostra em quantos projetos a ferramenta aparece.
    </p>

    <div class="mt-12 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @foreach($dados['skills'] as $categoria => $habilidades)
            <div class="panel p-6">
                <h3 class="font-mono text-xs uppercase tracking-[0.18em] text-muted">{{ $categoria }}</h3>
                <ul class="mt-5 grid grid-cols-2 gap-2">
                    @foreach($habilidades as $skill)
                        <li class="group flex items-center gap-3 rounded-lg border border-transparent px-2 py-2 transition hover:border-border hover:bg-foreground/5">
                            <i class="{{ $skill['icon'] }} text-2xl transition-transform duration-300 group-hover:scale-110"></i>
                            <span class="min-w-0 flex-1 text-sm text-foreground">{{ $skill['name'] }}</span>
                            @if($skill['projetos'] > 0)
                                <span class="font-mono text-xs text-muted" title="Usado em {{ $skill['projetos'] }} {{ $skill['projetos'] === 1 ? 'projeto' : 'projetos' }}">
                                    {{ $skill['projetos'] }}
                                </span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</section>
