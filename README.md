# m0abl1.dev

[![Testes](https://github.com/M0abl1/M0abl1.dev/actions/workflows/tests.yml/badge.svg)](https://github.com/M0abl1/M0abl1.dev/actions/workflows/tests.yml)

Site pessoal e currículo de **Moab Lima**, desenvolvedor full stack.

🔗 **No ar:** [m0abl1-dev.vercel.app](https://m0abl1-dev.vercel.app)

![Página inicial do m0abl1.dev](docs/screenshot.png)

O fundo é um céu de estrelas em canvas que é puxado pelo ponteiro (componente React `GravityStars`) e o resto da página é Blade. Projetos e ferramentas vêm dos repositórios públicos de [github.com/M0abl1](https://github.com/M0abl1).

---

## 🛠️ Stack

| Camada | Tecnologia | Para quê |
| :--- | :--- | :--- |
| Back-end | Laravel 12 · PHP 8.2 | Rota única e dados do currículo |
| Views | Blade | Layout e seções da página |
| Estilo | Tailwind CSS v4 (via Vite) | Tokens da identidade visual, temas claro e escuro |
| Fundo animado | React 19 + TypeScript + `motion` | `GravityStars`, montado como "ilha" React |
| Componentes | Estrutura shadcn/ui | `components/ui`, `lib/utils` e alias `@/` |
| Ícones | Devicon v2.16 · Font Awesome 6 | Ícones coloridos de linguagens e ferramentas |
| Deploy | Vercel (`vercel-php`) | Função serverless PHP + arquivos estáticos |

---

## 🧩 Estrutura

```
app/Http/Controllers/CurriculoController.php   # fonte única dos dados (projetos, ferramentas, formação)
resources/views/
├── layouts/site.blade.php                     # <head>, tema, fundo de estrelas, rodapé
├── curriculo.blade.php                        # monta as seções
└── partials/
    ├── header.blade.php                       # navegação, tema, GitHub, LinkedIn, copiar e-mail
    ├── hero.blade.php                         # nome, cargo, TCC e resumo
    ├── projects.blade.php                     # cards dos repositórios
    ├── skills.blade.php                       # ferramentas por categoria, com contagem de uso
    └── education.blade.php                    # graduação, TCC e destaques
resources/css/app.css                          # Tailwind v4 + tokens (--background, --accent, --warm…)
resources/js/
├── app.tsx                                    # entrada do Vite: monta o fundo em #starfield-root
├── components/ui/gravity-stars.tsx            # componente GravityStars
├── components/starfield-background.tsx        # fundo fixo: tema + repasse do ponteiro
└── lib/utils.ts                               # cn() = clsx + tailwind-merge
components.json                                # configuração do shadcn/ui
```

---

## 📦 Dados do GitHub

Tudo o que aparece em **Projetos** e **Stack** está em duas constantes do `CurriculoController`:

* `FERRAMENTAS`: chave → nome, ícone do Devicon e categoria. A lista saiu das linguagens que o GitHub detecta em cada repositório e dos manifestos de dependências (`package.json`, `composer.json`, `requirements.txt`, `pubspec.yaml`, `go.mod`, `Dockerfile` e workflows do GitHub Actions).
* `PROJETOS`: repositórios públicos (sem forks, arquivados, exercícios de aula e o README do perfil). O campo `stack` usa as chaves de `FERRAMENTAS` e `extras` guarda bibliotecas sem ícone. `demo` é opcional e vira o botão "ver online".

O controller conta em quantos projetos cada ferramenta aparece e calcula o resumo do topo da seção (repositórios, linguagens e ferramentas). Para incluir um projeto novo, basta adicionar uma entrada em `PROJETOS`. Os dados ficam no código de propósito: o site não depende da API do GitHub nem do limite de requisições dela.

---

## 🌌 Fundo GravityStars

* `gravity-stars.tsx` desenha as estrelas em um `<canvas>` com profundidade, brilho, cintilação e linhas entre estrelas próximas. O ponteiro cria um poço de gravidade que puxa e gira as estrelas.
* `starfield-background.tsx` deixa o componente fixo atrás de toda a página. Como o conteúdo Blade fica por cima do canvas, os eventos de ponteiro são capturados na janela e reenviados ao componente. Ele também observa a classe `dark` do `<html>` e troca a cor das estrelas quando o tema muda.
* Com `prefers-reduced-motion`, o céu fica parado. Fora da tela ou com a aba oculta, a animação pausa.

---

## 🎨 Identidade visual

* **Cores:** céu noturno (`--background`), ciano frio para ações e links (`--accent`) e âmbar quente como segunda cor (`--warm`), as duas pontas de matiz que tingem as estrelas. Sem cor de fundo no `body`, para o canvas aparecer.
* **Tipografia:** Geist para o texto e Geist Mono para marca, rótulos e tags.
* **Superfícies:** painéis translúcidos com desfoque (`.panel`) deixam o céu aparecer por trás.
* **Tema:** escuro por padrão. O botão do header alterna e salva a escolha em `localStorage`.
* **Movimento:** entrada única do hero no carregamento; cards sobem 2px no hover e botões reagem ao clique.

---

## ♿ Acessibilidade

* Link "Pular para o conteúdo principal" como primeiro item do Tab.
* `<header>`, `<nav>`, `<main>`, `<section>` e `<footer>` semânticos; títulos em ordem.
* Botões só com ícone têm `aria-label`; o aviso de e-mail copiado usa `role="status"`.
* Alvos de toque com pelo menos 44px e anel de foco visível em todos os controles.
* O fundo animado é `aria-hidden` e respeita `prefers-reduced-motion`.

---

## 💻 Rodando localmente

```bash
composer install
cp .env.example .env && php artisan key:generate
npm install
npm run dev          # em um terminal
php artisan serve    # em outro
```

Checagem de tipos: `npx tsc --noEmit`. Build de produção: `npm run build` (gera `public/build`).

---

## 🚀 Deploy (Vercel)

O site roda em [m0abl1-dev.vercel.app](https://m0abl1-dev.vercel.app) como função serverless PHP, no mesmo modelo do projeto [doce-encanto](https://github.com/M0abl1/doce-encanto):

* `api/index.php` é a entrada da função (runtime [`vercel-php`](https://github.com/vercel-community/php)); toda rota que não for estática cai nele.
* `vercel.json` serve `public/build`, `favicon.ico` e `robots.txt` como arquivos estáticos e aponta os caches do Laravel e as views compiladas para `/tmp`, a única pasta gravável. Sessões ficam em cookie, sem banco de dados.
* `public/build` é versionado: rode `npm run build` antes de cada commit que mexa em CSS ou TypeScript.
* `bootstrap/app.php` confia no proxy da Vercel para gerar URLs `https`.
* A variável `APP_KEY` fica configurada no painel do projeto na Vercel (gere com `php artisan key:generate --show`).

O `Dockerfile` continua no repositório como alternativa (estágio Node para os assets + PHP/Apache).

---

## Licença

[MIT](LICENSE)
