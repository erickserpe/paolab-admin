# PaoLab Admin — Painel Web

> Painel web do ecossistema **PaoLab**, desenvolvido em Laravel para a disciplina de Desenvolvimento de Aplicações Backend com Framework (TSI35D — UTFPR Guarapuava).

![Tela de detalhes de uma fornada](docs/screenshot.png)

## Sobre a aplicação

O **PaoLab** nasceu como um app mobile (React Native + Expo) para padeiros artesanais: um diário de fermentação natural. O **PaoLab Admin** é o lado web desse mesmo domínio: uma aplicação Laravel renderizada no servidor (Blade) onde os padeiros registram as fornadas e avaliam as dos colegas, e o administrador cuida dos dados de forma centralizada.

**O que ela faz**

- **Fermentações (fornadas):** o padeiro registra farinha, data de início, hidratação, temperatura ambiente, tempo de fermentação, observações e **foto da fornada**. A listagem tem filtro por padeiro, farinha e período.
- **Avaliações sensoriais:** cada usuário dá notas de 1 a 5 para **sabor, textura e aroma** das fornadas dos colegas. Ninguém avalia a própria fornada, e cada pessoa avalia uma fornada uma vez só.
- **Farinhas:** cadastro de referência (nome, tipo, teor de proteína). Todos consultam; só o admin cadastra, edita ou exclui. Uma farinha que já foi usada em fornadas não pode ser excluída.
- **Painel (dashboard):** totais, hidratação média, últimas fornadas e ranking das farinhas mais bem avaliadas.
- **Usuários:** o admin promove ou rebaixa usuários e remove contas.

**Para quem é:** padeiros artesanais e grupos de panificação (escolas, cursos, comunidades de fermentação natural) que querem comparar resultados entre fornadas e trocar avaliações, e um administrador que mantém o cadastro de farinhas.

**Perfis de acesso**

| Perfil  | Pode                                                                                                               |
| ------- | ------------------------------------------------------------------------------------------------------------------ |
| padeiro | registrar, editar e excluir **as próprias** fornadas; avaliar fornadas dos outros; consultar farinhas              |
| admin   | tudo o que o padeiro faz, mais: CRUD de farinhas, editar/excluir qualquer fornada ou avaliação, gerenciar usuários |

## Módulos da disciplina aplicados

Ao longo do desenvolvimento, **10 módulos** acabaram se encaixando na proposta do PaoLab. Como o vídeo tem no máximo 10 minutos, ele apresenta em detalhe os **5 módulos mais importantes** para o funcionamento da aplicação, nesta ordem:

### Apresentados no vídeo

1. **Módulo 07 — Forms e validação de requisições:** Form Requests (`FarinhaRequest`, `FermentacaoRequest`, `AvaliacaoSensorialRequest`) com regras, mensagens e nomes de campos em português, `authorize()` integrado às policies, `old()` e `@error` nas views. → `app/Http/Requests/`
2. **Módulo 08 — Autenticação de usuários:** login, cadastro e logout implementados à mão (sem starter kit) com `Auth::attempt`, “lembrar de mim”, regeneração de sessão, `throttle` no login e papéis `admin`/`padeiro`. → `app/Http/Controllers/Auth/`
3. **Módulo 09 — Migrações e relacionamentos:** migrations com chaves estrangeiras (`cascadeOnDelete`, `restrictOnDelete`), índice único composto e relacionamentos Eloquent `hasMany`/`belongsTo` entre usuários, farinhas, fermentações e avaliações. → `database/migrations/`, `app/Models/`
4. **Módulo 11 — Autorização com Policies e testes de feature:** `FarinhaPolicy`, `FermentacaoPolicy` (com a regra própria `avaliar`), `AvaliacaoSensorialPolicy` e `UserPolicy`, aplicadas em controllers, Form Requests e views; 24 testes cobrindo as regras. → `app/Policies/`, `tests/`
5. **Módulo 12 — Upload de arquivos:** foto da fornada salva no disco `public`, troca de foto apagando o arquivo antigo, remoção da foto e exclusão do arquivo junto com a fornada; testado com `Storage::fake`. → `app/Http/Controllers/FermentacaoController.php`

### Outros módulos aplicados no projeto

- **Módulo 04 — Roteamento:** grupos de rotas com middleware `guest` e `auth`, rotas `resource` com parâmetro renomeado (`fermentacoes` → `{fermentacao}`), rotas aninhadas e nomeadas. → `routes/web.php`
- **Módulo 05 — Views com Blade:** layout como componente (`<x-layouts.app>`), componentes anônimos reaproveitáveis (`x-campo`, `x-botao`, `x-nav-link`, `x-estrelas`, `x-cartao-numero`, `x-flash`) e formulários parciais com `@include`. → `resources/views/`
- **Módulo 06 — TailwindCSS:** Tailwind v4 via Vite com tema próprio (`@theme`) herdado do design system do PaoLab mobile (cores “casca”, “miolo” e “fermento”; fontes Fraunces e JetBrains Mono). → `resources/css/app.css`
- **Módulo 10 — Integridade e integração:** factories e seeder com dados realistas, busca isolada no Model (`scopeBusca`) com testes unitários e serviço `EstatisticasPadaria` injetado no controller do dashboard. → `database/`, `tests/Unit/`, `app/Services/`
- **Módulo 14 — CI com GitHub Actions:** workflow que instala as dependências (PHP 8.4) e roda a suíte de testes a cada push e pull request. → `.github/workflows/tests.yml`

## Como rodar localmente

Requisitos: **PHP 8.4+** (com `pdo_sqlite`, `mbstring`, `fileinfo`, `gd`), **Composer** e, opcionalmente, **Node 20+**.

```bash
git clone https://github.com/erickserpe/paolab-admin.git
cd paolab-admin

composer install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link

# Opcional: compila o Tailwind. Sem isso, o layout carrega o Tailwind via CDN.
npm install && npm run build

php artisan serve
```

Acesse http://localhost:8000 e entre com um dos usuários criados pelo seeder (senha `password` para todos):

| Perfil  | E-mail                |
| ------- | --------------------- |
| admin   | `admin@paolab.test`   |
| padeiro | `padeiro@paolab.test` |

Para rodar os testes:

```bash
php artisan test
```

O projeto usa SQLite por padrão. As variáveis de ambiente estão em `.env.example`.

## Stack

Laravel 13 · PHP 8.4 · Blade · TailwindCSS 4 · Eloquent/SQLite · PHPUnit · GitHub Actions

## Artefatos de engenharia de software

A pasta [`docs/`](./docs/artefatos.md) tem a modelagem do banco (DER), os requisitos priorizados (MoSCoW) e o planejamento de sprints do Checkpoint 1.

- Protótipos de tela (domínio do app mobile): [Figma — PaoLab Mobile](https://www.figma.com/design/cpvoitQcVrBi2hYD4pNeCO/pao-lab-moblie)
- App mobile: [pao-lab-mobile](https://github.com/erickserpe/pao-lab-mobile)

## Vídeo de apresentação

https://youtu.be/xbycjzhWdlA?si=7kaOHUFifP2HMBkz
