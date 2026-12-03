<x-layouts.app titulo="Painel">
    <div class="mb-8">
        <p class="font-mono text-xs uppercase tracking-widest text-casca/70">{{ now()->translatedFormat('l, d \d\e F') }}</p>
        <h1 class="font-serif text-4xl font-bold text-casca-escura">Olá, {{ strtok(auth()->user()->name, ' ') }}.</h1>
        <p class="text-casca/80">
            {{ auth()->user()->isAdmin() ? 'Visão geral de todo o ecossistema PaoLab.' : 'Acompanhe suas fornadas e o que a comunidade anda assando.' }}
        </p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-cartao-numero :rotulo="auth()->user()->isAdmin() ? 'Fermentações' : 'Minhas fornadas'" :valor="$resumo['fermentacoes']" />
        <x-cartao-numero rotulo="Hidratação média" :valor="$resumo['hidratacao_media']" sufixo="%" />
        <x-cartao-numero rotulo="Farinhas cadastradas" :valor="$resumo['farinhas']" />
        <x-cartao-numero rotulo="Avaliações sensoriais" :valor="$resumo['avaliacoes']" />
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-5">
        <section class="lg:col-span-3">
            <div class="mb-3 flex items-baseline justify-between">
                <h2 class="font-serif text-2xl font-bold text-casca-escura">Últimas fornadas</h2>
                <a href="{{ route('fermentacoes.create') }}" class="text-sm font-semibold text-casca underline">+ Registrar fornada</a>
            </div>
            <div class="divide-y divide-casca/10 overflow-hidden rounded-2xl bg-white">
                @forelse ($ultimas as $f)
                    <a href="{{ route('fermentacoes.show', $f) }}" class="flex items-center gap-4 p-4 hover:bg-farinha">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-miolo text-xl">
                            @if ($f->fotoUrl()) <img src="{{ $f->fotoUrl() }}" alt="" class="h-full w-full object-cover"> @else 🍞 @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold">{{ $f->farinha->nome }}</p>
                            <p class="text-sm text-casca/70">{{ $f->padeiro->name }} · {{ $f->data_inicio->format('d/m H:i') }}</p>
                        </div>
                        <p class="font-mono text-sm">{{ $f->hidratacao_percentual }}%</p>
                    </a>
                @empty
                    <p class="p-6 text-sm text-casca/70">Nenhuma fornada registrada ainda.</p>
                @endforelse
            </div>
        </section>

        <section class="lg:col-span-2">
            <h2 class="mb-3 font-serif text-2xl font-bold text-casca-escura">Farinhas mais bem avaliadas</h2>
            <div class="space-y-3 rounded-2xl bg-white p-5">
                @forelse ($ranking as $i => $item)
                    <div>
                        <div class="flex justify-between text-sm">
                            <span><span class="font-mono text-casca/60">{{ $i + 1 }}.</span> {{ $item['nome'] }}</span>
                            <span class="font-mono">{{ number_format($item['media'], 1, ',', '') }} <span class="text-casca/50">({{ $item['total'] }})</span></span>
                        </div>
                        <div class="mt-1 h-2 rounded-full bg-miolo">
                            <div class="h-2 rounded-full bg-fermento" style="width: {{ $item['media'] / 5 * 100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-casca/70">Sem avaliações ainda.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.app>
