<?php

namespace App\Http\Controllers;

class CurriculoController extends Controller
{
    /**
     * Ferramentas encontradas nos repositórios públicos de github.com/M0abl1
     * (linguagens do GitHub, tópicos e manifestos: package.json, composer.json,
     * requirements.txt, pubspec.yaml, go.mod, Dockerfile e workflows).
     * chave => [nome, ícone devicon, categoria]
     */
    private const FERRAMENTAS = [
        // Linguagens
        'typescript' => ['TypeScript', 'devicon-typescript-plain colored', 'Linguagens'],
        'javascript' => ['JavaScript', 'devicon-javascript-plain colored', 'Linguagens'],
        'python' => ['Python', 'devicon-python-plain colored', 'Linguagens'],
        'php' => ['PHP', 'devicon-php-plain colored', 'Linguagens'],
        'go' => ['Go', 'devicon-go-plain colored', 'Linguagens'],
        'dart' => ['Dart', 'devicon-dart-plain colored', 'Linguagens'],
        'kotlin' => ['Kotlin', 'devicon-kotlin-plain colored', 'Linguagens'],
        'gdscript' => ['GDScript', 'devicon-godot-plain colored', 'Linguagens'],

        // Front-end
        'react' => ['React', 'devicon-react-original colored', 'Front-end'],
        'nextjs' => ['Next.js', 'devicon-nextjs-plain', 'Front-end'],
        'tailwind' => ['Tailwind CSS', 'devicon-tailwindcss-original colored', 'Front-end'],
        'vite' => ['Vite', 'devicon-vitejs-plain colored', 'Front-end'],
        'html' => ['HTML5', 'devicon-html5-plain colored', 'Front-end'],
        'css' => ['CSS3', 'devicon-css3-plain colored', 'Front-end'],

        // Back-end e dados
        'laravel' => ['Laravel', 'devicon-laravel-original colored', 'Back-end e dados'],
        'fastapi' => ['FastAPI', 'devicon-fastapi-plain colored', 'Back-end e dados'],
        'nodejs' => ['Node.js', 'devicon-nodejs-plain colored', 'Back-end e dados'],
        'sqlalchemy' => ['SQLAlchemy', 'devicon-sqlalchemy-plain', 'Back-end e dados'],
        'postgresql' => ['PostgreSQL', 'devicon-postgresql-plain colored', 'Back-end e dados'],
        'sqlite' => ['SQLite', 'devicon-sqlite-plain colored', 'Back-end e dados'],
        'firebase' => ['Firebase', 'devicon-firebase-plain colored', 'Back-end e dados'],

        // Apps, jogos e ciência
        'flutter' => ['Flutter', 'devicon-flutter-plain colored', 'Apps, jogos e ciência'],
        'electron' => ['Electron', 'devicon-electron-original', 'Apps, jogos e ciência'],
        'godot' => ['Godot', 'devicon-godot-plain colored', 'Apps, jogos e ciência'],
        'android' => ['Android', 'devicon-android-plain colored', 'Apps, jogos e ciência'],
        'numpy' => ['NumPy', 'devicon-numpy-plain colored', 'Apps, jogos e ciência'],
        'matplotlib' => ['Matplotlib', 'devicon-matplotlib-plain', 'Apps, jogos e ciência'],

        // Infra e ferramentas
        'docker' => ['Docker', 'devicon-docker-plain colored', 'Infra e ferramentas'],
        'githubactions' => ['GitHub Actions', 'devicon-githubactions-plain colored', 'Infra e ferramentas'],
        'cloudflare' => ['Cloudflare', 'devicon-cloudflare-plain colored', 'Infra e ferramentas'],
        'vercel' => ['Vercel', 'devicon-vercel-plain', 'Infra e ferramentas'],
        'pytest' => ['pytest', 'devicon-pytest-plain colored', 'Infra e ferramentas'],
        'bash' => ['Shell', 'devicon-bash-plain', 'Infra e ferramentas'],
        'powershell' => ['PowerShell', 'devicon-powershell-plain', 'Infra e ferramentas'],
    ];

    /**
     * Repositórios públicos (sem forks, arquivados, exercícios de aula e o README do perfil).
     * 'stack' usa as chaves de FERRAMENTAS; 'extras' são bibliotecas sem ícone.
     */
    private const PROJETOS = [
        [
            'nome' => 'Portal de Gestão Interna',
            'repo' => 'portal-gestao-interna',
            'tipo' => 'Full stack',
            'icone' => 'devicon-fastapi-plain colored',
            'descricao' => 'Ofícios, demandas, RH, dossiês e finanças públicas em um único painel. Front em Next.js na Cloudflare, API em FastAPI com PostgreSQL.',
            'stack' => ['nextjs', 'react', 'typescript', 'tailwind', 'vite', 'fastapi', 'python', 'sqlalchemy', 'postgresql', 'docker', 'cloudflare', 'githubactions', 'pytest', 'powershell'],
            'extras' => ['Drizzle', 'Alembic'],
        ],
        [
            'nome' => 'Controle Financeiro',
            'repo' => 'controle-financeiro',
            'tipo' => 'PWA',
            'icone' => 'devicon-react-original colored',
            'descricao' => 'Finanças pessoais: distribuição da renda, metas, reserva de emergência e carteira de investimentos, instalável como app.',
            'stack' => ['react', 'typescript', 'vite', 'firebase', 'html', 'css'],
            'extras' => ['Recharts'],
        ],
        [
            'nome' => 'ytconv',
            'repo' => 'youtube_converter',
            'tipo' => 'CLI',
            'icone' => 'devicon-go-original-wordmark colored',
            'descricao' => 'Baixa vídeos, áudio e playlists inteiras do YouTube pelo terminal ou por uma interface web local. Um único binário Go, com app Android e releases automáticas.',
            'stack' => ['go', 'kotlin', 'android', 'python', 'javascript', 'html', 'css', 'bash', 'githubactions'],
            'extras' => ['Cobra', 'Lip Gloss'],
        ],
        [
            'nome' => 'Doce Encanto',
            'repo' => 'doce-encanto',
            'demo' => 'https://doce-encanto-tau.vercel.app',
            'tipo' => 'E-commerce',
            'icone' => 'devicon-laravel-original colored',
            'descricao' => 'Confeitaria online com cardápio de 50 bolos e tortas, encomendas com data de retirada e painel administrativo.',
            'stack' => ['laravel', 'php', 'sqlite', 'tailwind', 'vite', 'javascript', 'css', 'vercel'],
            'extras' => ['Blade', 'PHPUnit'],
        ],
        [
            'nome' => 'Painel Minecraft',
            'repo' => 'painel-minecraft',
            'tipo' => 'Self-hosted',
            'icone' => 'devicon-python-plain colored',
            'descricao' => 'Administração de um servidor Minecraft, com acesso restrito à rede privada via Tailscale.',
            'stack' => ['fastapi', 'python', 'sqlite', 'javascript', 'html'],
            'extras' => ['Tailscale', 'Uvicorn'],
        ],
        [
            'nome' => 'PokeIdle Manager',
            'repo' => 'pokeidle-manager',
            'tipo' => 'Desktop',
            'icone' => 'devicon-electron-original colored',
            'descricao' => 'Painel para gerenciar até quatro contas do PokeIdle, rodando somente no próprio computador.',
            'stack' => ['electron', 'nodejs', 'javascript', 'html'],
            'extras' => [],
        ],
        [
            'nome' => 'Jogo do Folclore',
            'repo' => 'jogo-do-folclore',
            'tipo' => 'Jogo',
            'icone' => 'devicon-godot-plain colored',
            'descricao' => 'Plataforma 2D com personagens e cenários do folclore brasileiro.',
            'stack' => ['godot', 'gdscript'],
            'extras' => [],
        ],
        [
            'nome' => 'Sistema de Almoxarifado',
            'repo' => 'sistema-almoxarifado',
            'tipo' => 'Web app',
            'icone' => 'devicon-firebase-plain colored',
            'descricao' => 'Estoque, patrimônio, movimentações e relatórios de um almoxarifado.',
            'stack' => ['javascript', 'firebase', 'tailwind', 'html', 'css'],
            'extras' => ['Firestore'],
        ],
        [
            'nome' => 'Ponto Eletrônico',
            'repo' => 'ponto-eletronico',
            'tipo' => 'Web app',
            'icone' => 'devicon-javascript-plain colored',
            'descricao' => 'Registro de ponto por geolocalização, com área administrativa.',
            'stack' => ['javascript', 'firebase', 'html'],
            'extras' => [],
        ],
        [
            'nome' => 'Gestão de Manutenção',
            'repo' => 'gestao-manutencao',
            'tipo' => 'Web app',
            'icone' => 'devicon-html5-plain colored',
            'descricao' => 'Demandas de manutenção com painéis de supervisor e técnico e estoque de materiais.',
            'stack' => ['javascript', 'firebase', 'html', 'css'],
            'extras' => ['Firestore'],
        ],
        [
            'nome' => 'Simulador PID',
            'repo' => 'simulador-controle-pid',
            'tipo' => 'Engenharia',
            'icone' => 'devicon-matplotlib-plain colored',
            'descricao' => 'Simulador de controlador PID com alocação de polos, interface Tkinter e gráficos da resposta.',
            'stack' => ['python', 'numpy', 'matplotlib'],
            'extras' => ['SciPy', 'Tkinter'],
        ],
        [
            'nome' => 'Learn & Grow',
            'repo' => 'learn-grow-app',
            'tipo' => 'Mobile',
            'icone' => 'devicon-flutter-plain colored',
            'descricao' => 'App de estudos com cursos, tarefas, eventos e anotações.',
            'stack' => ['flutter', 'dart', 'android'],
            'extras' => ['Provider'],
        ],
    ];

    public function index()
    {
        $projetos = array_map(function (array $projeto) {
            $projeto['tags'] = array_merge(
                array_map(fn ($chave) => self::FERRAMENTAS[$chave][0], $projeto['stack']),
                $projeto['extras'],
            );

            return $projeto;
        }, self::PROJETOS);

        // Quantos projetos usam cada ferramenta.
        $uso = array_count_values(array_merge(...array_column(self::PROJETOS, 'stack')));

        $skills = [];
        foreach (self::FERRAMENTAS as $chave => [$nome, $icone, $categoria]) {
            $skills[$categoria][] = ['name' => $nome, 'icon' => $icone, 'projetos' => $uso[$chave] ?? 0];
        }
        foreach ($skills as &$itens) {
            usort($itens, fn ($a, $b) => $b['projetos'] <=> $a['projetos']);
        }
        unset($itens);

        $linguagens = count(array_filter(self::FERRAMENTAS, fn ($f) => $f[2] === 'Linguagens'));

        $dados = [
            'nome' => 'Moab Lima Silva',
            'nome_curto' => 'Moab Lima',
            'handle' => 'm0abl1',
            'cargo' => 'Desenvolvedor Full Stack',
            'subtitulo' => 'Engenharia da Computação · Bahia, Brasil',
            'chamada' => 'Construo sistemas web de gestão, ferramentas de linha de comando, apps e jogos.',
            'resumo' => 'Engenharia da Computação pela UNIFAN. Faço sistemas completos de estoque, ponto eletrônico, finanças e painéis administrativos, com Laravel, FastAPI, Next.js e Firebase. Também escrevo CLIs em Go e jogos em Godot.',
            'pesquisa' => [
                'titulo' => 'TCC concluído',
                'texto' => 'Visão computacional e IA aplicadas à tradução de Libras, com Python, OpenCV e MediaPipe.',
            ],
            'contato' => [
                'email' => 'moablima2016@gmail.com',
                'linkedin' => 'linkedin.com/in/M0abl1',
                'github' => 'github.com/M0abl1',
            ],
            'projetos' => $projetos,
            'resumo_github' => [
                'projetos' => count($projetos),
                'linguagens' => $linguagens,
                'ferramentas' => count(self::FERRAMENTAS),
            ],
            'skills' => $skills,
            'educacao' => [
                [
                    'curso' => 'Engenharia da Computação',
                    'instituicao' => 'UNIFAN',
                    'periodo' => '2022 – 2025',
                    'status' => 'Concluído',
                ],
            ],
        ];

        return view('curriculo', compact('dados'));
    }
}
