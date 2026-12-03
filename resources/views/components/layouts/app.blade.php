@props(['titulo' => null])
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titulo ? $titulo.' · ' : '' }}PaoLab Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Fallback caso o "npm run build" ainda não tenha sido executado --}}
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style type="text/tailwindcss">
            @theme {
                --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;
                --font-serif: 'Fraunces', ui-serif, Georgia, serif;
                --font-mono: 'JetBrains Mono', ui-monospace, monospace;
                --color-farinha: #f7f1e6;
                --color-miolo: #efe4d0;
                --color-casca: #8a4b22;
                --color-casca-escura: #5c2f14;
                --color-fermento: #c98b3a;
                --color-carvao: #2b2420;
            }
        </style>
    @endif
</head>
<body class="min-h-screen bg-farinha font-sans text-carvao antialiased">
    @auth
        <header class="border-b border-casca/15 bg-farinha/90 backdrop-blur sticky top-0 z-10">
            <nav class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 gap-y-2 px-6 py-4">
                <a href="{{ route('dashboard') }}" class="font-serif text-2xl font-bold text-casca-escura">
                    Pão<span class="text-fermento">Lab</span>
                    <span class="ml-1 align-middle font-mono text-[10px] uppercase tracking-widest text-casca/70">admin</span>
                </a>

                <div class="flex flex-1 flex-wrap gap-1 text-sm font-medium">
                    <x-nav-link :href="route('dashboard')" :ativo="request()->routeIs('dashboard')">Painel</x-nav-link>
                    <x-nav-link :href="route('fermentacoes.index')" :ativo="request()->routeIs('fermentacoes.*')">Fermentações</x-nav-link>
                    <x-nav-link :href="route('farinhas.index')" :ativo="request()->routeIs('farinhas.*')">Farinhas</x-nav-link>
                    <x-nav-link :href="route('avaliacoes.index')" :ativo="request()->routeIs('avaliacoes.*')">Avaliações</x-nav-link>
                    @can('viewAny', App\Models\User::class)
                        <x-nav-link :href="route('usuarios.index')" :ativo="request()->routeIs('usuarios.*')">Usuários</x-nav-link>
                    @endcan
                </div>

                <div class="flex items-center gap-3 text-sm">
                    <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                    <span class="rounded-full px-2 py-0.5 font-mono text-[11px] uppercase {{ auth()->user()->isAdmin() ? 'bg-casca text-farinha' : 'bg-miolo text-casca-escura' }}">
                        {{ auth()->user()->role }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-casca underline-offset-4 hover:underline">Sair</button>
                    </form>
                </div>
            </nav>
        </header>
    @endauth

    <main class="mx-auto max-w-6xl px-6 py-8">
        <x-flash />
        {{ $slot }}
    </main>

    <footer class="mx-auto max-w-6xl px-6 pb-8 font-mono text-xs text-casca/60">
        PaoLab Admin · TSI35D · UTFPR Guarapuava
    </footer>
</body>
</html>
