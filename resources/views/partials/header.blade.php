<header class="fixed inset-x-0 top-0 z-50 border-b border-border bg-background/60 backdrop-blur-xl">
    <nav class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-4 px-5 md:px-8" aria-label="Principal">

        <a href="#topo" class="group flex items-baseline font-mono text-base font-medium tracking-tight">
            <span class="text-foreground">{{ $dados['handle'] }}</span><span class="text-accent transition group-hover:text-warm">.dev</span>
        </a>

        <ul class="hidden items-center gap-8 text-sm text-muted md:flex">
            <li><a href="#projetos" class="link-underline hover:text-foreground">Projetos</a></li>
            <li><a href="#stack" class="link-underline hover:text-foreground">Stack</a></li>
            <li><a href="#formacao" class="link-underline hover:text-foreground">Formação</a></li>
        </ul>

        <div class="flex items-center gap-1">
            <button id="theme-toggle" type="button" class="icon-btn" aria-label="Alternar tema claro e escuro">
                <i id="theme-toggle-dark-icon" class="fas fa-moon hidden"></i>
                <i id="theme-toggle-light-icon" class="fas fa-sun hidden"></i>
            </button>

            <span class="mx-1 hidden h-5 w-px bg-border sm:block"></span>

            <a href="https://{{ $dados['contato']['github'] }}" target="_blank" rel="noopener" class="icon-btn" aria-label="GitHub">
                <i class="fab fa-github text-lg"></i>
            </a>
            <a href="https://{{ $dados['contato']['linkedin'] }}" target="_blank" rel="noopener" class="icon-btn" aria-label="LinkedIn">
                <i class="fab fa-linkedin text-lg"></i>
            </a>

            <div class="relative">
                <button id="btn-copy-email" type="button" data-email="{{ $dados['contato']['email'] }}"
                        class="icon-btn peer" aria-label="Copiar e-mail">
                    <i id="icon-email" class="fas fa-envelope text-lg"></i>
                    <i id="icon-success" class="fas fa-check hidden text-lg text-accent"></i>
                </button>
                <span id="tooltip-msg" role="status"
                      class="pointer-events-none absolute right-0 top-full mt-2 whitespace-nowrap rounded-md border border-border bg-surface-strong px-2.5 py-1 font-mono text-xs text-foreground opacity-0 backdrop-blur-md transition-opacity peer-hover:opacity-100 peer-focus-visible:opacity-100">
                    Copiar e-mail
                </span>
            </div>
        </div>
    </nav>
</header>

<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
    (function () {
        var root = document.documentElement;
        var themeToggleBtn = document.getElementById('theme-toggle');
        var darkIcon = document.getElementById('theme-toggle-dark-icon');
        var lightIcon = document.getElementById('theme-toggle-light-icon');

        function updateIcons() {
            var isDark = root.classList.contains('dark');
            darkIcon.classList.toggle('hidden', isDark);
            lightIcon.classList.toggle('hidden', !isDark);
        }
        updateIcons();

        themeToggleBtn.addEventListener('click', function () {
            root.classList.toggle('dark');
            localStorage.setItem('theme', root.classList.contains('dark') ? 'dark' : 'light');
            updateIcons();
        });

        var btnCopy = document.getElementById('btn-copy-email');
        var iconEmail = document.getElementById('icon-email');
        var iconSuccess = document.getElementById('icon-success');
        var tooltipMsg = document.getElementById('tooltip-msg');

        btnCopy.addEventListener('click', function () {
            var email = this.getAttribute('data-email');
            navigator.clipboard.writeText(email).then(function () {
                iconEmail.classList.add('hidden');
                iconSuccess.classList.remove('hidden');
                tooltipMsg.textContent = 'E-mail copiado!';
                tooltipMsg.classList.add('opacity-100');

                setTimeout(function () {
                    iconEmail.classList.remove('hidden');
                    iconSuccess.classList.add('hidden');
                    tooltipMsg.textContent = 'Copiar e-mail';
                    tooltipMsg.classList.remove('opacity-100');
                }, 2000);
            }).catch(function () {
                window.location.href = 'mailto:' + email;
            });
        });
    })();
</script>
