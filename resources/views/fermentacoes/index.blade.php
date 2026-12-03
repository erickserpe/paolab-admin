<x-layouts.app titulo="Fermentações">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-serif text-4xl font-bold text-casca-escura">Fermentações</h1>
            <p class="text-casca/80">Fornadas registradas pelos padeiros.</p>
        </div>
        <a href="{{ route('fermentacoes.create') }}" class="rounded-lg bg-casca px-4 py-2 text-sm font-semibold text-farinha hover:bg-casca-escura">+ Registrar fornada</a>
    </div>

    <form method="GET" class="mb-6 flex flex-wrap items-end gap-3 rounded-2xl bg-miolo p-4">
        <div class="flex-1">
            <label class="mb-1 block font-mono text-xs uppercase text-casca/70">Padeiro ou farinha</label>
            <input name="busca" value="{{ request('busca') }}" class="w-full rounded-lg border border-casca/20 bg-white px-3 py-2">
        </div>
        <div>
            <label class="mb-1 block font-mono text-xs uppercase text-casca/70">De</label>
            <input type="date" name="de" value="{{ request('de') }}" class="rounded-lg border border-casca/20 bg-white px-3 py-2">
        </div>
        <div>
            <label class="mb-1 block font-mono text-xs uppercase text-casca/70">Até</label>
            <input type="date" name="ate" value="{{ request('ate') }}" class="rounded-lg border border-casca/20 bg-white px-3 py-2">
        </div>
        <x-botao variante="secundario">Filtrar</x-botao>
        @if (request()->hasAny(['busca', 'de', 'ate']))
            <a href="{{ route('fermentacoes.index') }}" class="px-2 py-2 text-sm text-casca underline">Limpar</a>
        @endif
    </form>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($fermentacoes as $f)
            <a href="{{ route('fermentacoes.show', $f) }}" class="group overflow-hidden rounded-2xl bg-white transition hover:shadow-md">
                <div class="flex h-40 items-center justify-center bg-miolo text-5xl">
                    @if ($f->fotoUrl())
                        <img src="{{ $f->fotoUrl() }}" alt="Foto da fornada" class="h-full w-full object-cover">
                    @else
                        🍞
                    @endif
                </div>
                <div class="p-4">
                    <p class="font-serif text-lg font-bold text-casca-escura group-hover:underline">{{ $f->farinha->nome }}</p>
                    <p class="text-sm text-casca/70">{{ $f->padeiro->name }} · {{ $f->data_inicio->format('d/m/Y') }}</p>
                    <div class="mt-3 flex gap-3 font-mono text-xs">
                        <span title="Hidratação">💧 {{ $f->hidratacao_percentual }}%</span>
                        <span title="Temperatura">🌡 {{ $f->temperatura_ambiente }}°C</span>
                        <span title="Tempo">⏱ {{ $f->tempo_fermentacao_horas }}h</span>
                        <span title="Avaliações">★ {{ $f->avaliacoes_count }}</span>
                    </div>
                </div>
            </a>
        @empty
            <p class="col-span-full rounded-2xl bg-white p-8 text-center text-casca/70">Nenhuma fermentação encontrada.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $fermentacoes->links() }}</div>
</x-layouts.app>
