<x-layouts.app titulo="Usuários">
    <h1 class="font-serif text-4xl font-bold text-casca-escura">Usuários</h1>
    <p class="mb-6 text-casca/80">Gestão de padeiros e administradores (somente admin).</p>

    <div class="overflow-x-auto rounded-2xl bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-miolo font-mono text-xs uppercase tracking-wider text-casca-escura">
                <tr>
                    <th class="px-4 py-3">Nome</th>
                    <th class="px-4 py-3">E-mail</th>
                    <th class="px-4 py-3">Papel</th>
                    <th class="px-4 py-3 text-right">Fornadas</th>
                    <th class="px-4 py-3 text-right">Avaliações</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-casca/10">
                @foreach ($usuarios as $u)
                    <tr class="hover:bg-farinha">
                        <td class="px-4 py-3 font-semibold">{{ $u->name }}</td>
                        <td class="px-4 py-3">{{ $u->email }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 font-mono text-[11px] uppercase {{ $u->isAdmin() ? 'bg-casca text-farinha' : 'bg-miolo text-casca-escura' }}">{{ $u->role }}</span>
                        </td>
                        <td class="px-4 py-3 text-right font-mono">{{ $u->fermentacoes_count }}</td>
                        <td class="px-4 py-3 text-right font-mono">{{ $u->avaliacoes_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                @can('update', $u)
                                    <form method="POST" action="{{ route('usuarios.papel', $u) }}">
                                        @csrf @method('PATCH')
                                        <x-botao variante="secundario">{{ $u->isAdmin() ? 'Tornar padeiro' : 'Tornar admin' }}</x-botao>
                                    </form>
                                @endcan
                                @can('delete', $u)
                                    <form method="POST" action="{{ route('usuarios.destroy', $u) }}" onsubmit="return confirm('Remover {{ $u->name }} e todas as fornadas dele?')">
                                        @csrf @method('DELETE')
                                        <x-botao variante="perigo">Remover</x-botao>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $usuarios->links() }}</div>
</x-layouts.app>
