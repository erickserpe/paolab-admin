<x-layouts.app titulo="Avaliações">
    <h1 class="font-serif text-4xl font-bold text-casca-escura">Avaliações sensoriais</h1>
    <p class="mb-6 text-casca/80">Notas de 1 a 5 para sabor, textura e aroma de cada fornada.</p>

    <div class="overflow-x-auto rounded-2xl bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-miolo font-mono text-xs uppercase tracking-wider text-casca-escura">
                <tr>
                    <th class="px-4 py-3">Fornada</th>
                    <th class="px-4 py-3">Avaliador</th>
                    <th class="px-4 py-3">Sabor</th>
                    <th class="px-4 py-3">Textura</th>
                    <th class="px-4 py-3">Aroma</th>
                    <th class="px-4 py-3 text-right">Média</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-casca/10">
                @forelse ($avaliacoes as $a)
                    <tr class="hover:bg-farinha">
                        <td class="px-4 py-3">
                            <a href="{{ route('fermentacoes.show', $a->fermentacao) }}" class="font-semibold hover:underline">{{ $a->fermentacao->farinha->nome }}</a>
                            <p class="text-xs text-casca/70">de {{ $a->fermentacao->padeiro->name }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $a->autor->name }}</td>
                        <td class="px-4 py-3"><x-estrelas :nota="$a->nota_sabor" /></td>
                        <td class="px-4 py-3"><x-estrelas :nota="$a->nota_textura" /></td>
                        <td class="px-4 py-3"><x-estrelas :nota="$a->nota_aroma" /></td>
                        <td class="px-4 py-3 text-right font-serif text-lg font-bold text-fermento">{{ number_format($a->media(), 1, ',', '') }}</td>
                        <td class="px-4 py-3 text-right">
                            @can('delete', $a)
                                <form method="POST" action="{{ route('avaliacoes.destroy', $a) }}">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-red-700 hover:underline">remover</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-casca/70">Nenhuma avaliação ainda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $avaliacoes->links() }}</div>
</x-layouts.app>
