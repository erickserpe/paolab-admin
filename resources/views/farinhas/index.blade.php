<x-layouts.app titulo="Farinhas">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-serif text-4xl font-bold text-casca-escura">Farinhas</h1>
            <p class="text-casca/80">Cadastro de referência usado nas fermentações.</p>
        </div>
        @can('create', App\Models\Farinha::class)
            <a href="{{ route('farinhas.create') }}" class="rounded-lg bg-casca px-4 py-2 text-sm font-semibold text-farinha hover:bg-casca-escura">+ Nova farinha</a>
        @endcan
    </div>

    <form method="GET" class="mb-4 flex gap-2">
        <input name="busca" value="{{ request('busca') }}" placeholder="Buscar por nome ou tipo..."
            class="w-full max-w-sm rounded-lg border border-casca/20 bg-white px-3 py-2">
        <x-botao variante="secundario">Buscar</x-botao>
    </form>

    <div class="overflow-x-auto rounded-2xl bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-miolo font-mono text-xs uppercase tracking-wider text-casca-escura">
                <tr>
                    <th class="px-4 py-3">Nome</th>
                    <th class="px-4 py-3">Tipo</th>
                    <th class="px-4 py-3 text-right">Proteína</th>
                    <th class="px-4 py-3 text-right">Usada em</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-casca/10">
                @forelse ($farinhas as $farinha)
                    <tr class="hover:bg-farinha">
                        <td class="px-4 py-3">
                            <p class="font-semibold">{{ $farinha->nome }}</p>
                            @if ($farinha->observacoes)<p class="text-xs text-casca/70">{{ $farinha->observacoes }}</p>@endif
                        </td>
                        <td class="px-4 py-3">{{ $farinha->tipo }}</td>
                        <td class="px-4 py-3 text-right font-mono">{{ $farinha->teor_proteina }}%</td>
                        <td class="px-4 py-3 text-right font-mono">{{ $farinha->fermentacoes_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                @can('update', $farinha)
                                    <a href="{{ route('farinhas.edit', $farinha) }}" class="rounded-lg px-3 py-1.5 text-casca hover:bg-miolo">Editar</a>
                                @endcan
                                @can('delete', $farinha)
                                    <form method="POST" action="{{ route('farinhas.destroy', $farinha) }}" onsubmit="return confirm('Excluir esta farinha?')">
                                        @csrf @method('DELETE')
                                        <x-botao variante="perigo">Excluir</x-botao>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-casca/70">Nenhuma farinha encontrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $farinhas->links() }}</div>
</x-layouts.app>
