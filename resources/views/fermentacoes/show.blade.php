@php($classificacao = App\Services\EstatisticasPadaria::classificarHidratacao((float) $fermentacao->hidratacao_percentual))
<x-layouts.app :titulo="'Fornada de '.$fermentacao->padeiro->name">
    <a href="{{ route('fermentacoes.index') }}" class="text-sm text-casca underline">← Fermentações</a>

    <div class="mt-4 grid gap-8 lg:grid-cols-2">
        <div class="overflow-hidden rounded-3xl bg-miolo">
            @if ($fermentacao->fotoUrl())
                <img src="{{ $fermentacao->fotoUrl() }}" alt="Foto da fornada" class="h-full max-h-[28rem] w-full object-cover">
            @else
                <div class="flex h-80 items-center justify-center text-8xl">🍞</div>
            @endif
        </div>

        <div>
            <p class="font-mono text-xs uppercase tracking-widest text-casca/70">{{ $fermentacao->data_inicio->format('d/m/Y') }} às {{ $fermentacao->data_inicio->format('H:i') }}</p>
            <h1 class="font-serif text-4xl font-bold text-casca-escura">{{ $fermentacao->farinha->nome }}</h1>
            <p class="text-casca/80">por {{ $fermentacao->padeiro->name }} · {{ $fermentacao->farinha->tipo }}</p>

            <dl class="mt-6 grid grid-cols-3 gap-3">
                <div class="rounded-2xl bg-white p-4">
                    <dt class="font-mono text-[11px] uppercase text-casca/60">Hidratação</dt>
                    <dd class="font-mono text-2xl font-semibold">{{ $fermentacao->hidratacao_percentual }}%</dd>
                    <dd class="text-xs text-casca/70">{{ $classificacao }}</dd>
                </div>
                <div class="rounded-2xl bg-white p-4">
                    <dt class="font-mono text-[11px] uppercase text-casca/60">Ambiente</dt>
                    <dd class="font-mono text-2xl font-semibold">{{ $fermentacao->temperatura_ambiente }}°C</dd>
                </div>
                <div class="rounded-2xl bg-white p-4">
                    <dt class="font-mono text-[11px] uppercase text-casca/60">Tempo</dt>
                    <dd class="font-mono text-2xl font-semibold">{{ $fermentacao->tempo_fermentacao_horas }}h</dd>
                </div>
            </dl>

            @if ($fermentacao->observacoes)
                <p class="mt-6 border-l-4 border-fermento pl-4 font-serif text-lg italic">{{ $fermentacao->observacoes }}</p>
            @endif

            <div class="mt-6 flex flex-wrap gap-2">
                @can('update', $fermentacao)
                    <a href="{{ route('fermentacoes.edit', $fermentacao) }}" class="rounded-lg border border-casca/30 px-4 py-2 text-sm font-semibold text-casca-escura hover:bg-miolo">Editar</a>
                    @if ($fermentacao->foto_path)
                        <form method="POST" action="{{ route('fermentacoes.foto.destroy', $fermentacao) }}">
                            @csrf @method('DELETE')
                            <x-botao variante="secundario">Remover foto</x-botao>
                        </form>
                    @endif
                @endcan
                @can('delete', $fermentacao)
                    <form method="POST" action="{{ route('fermentacoes.destroy', $fermentacao) }}" onsubmit="return confirm('Excluir esta fornada?')">
                        @csrf @method('DELETE')
                        <x-botao variante="perigo">Excluir fornada</x-botao>
                    </form>
                @endcan
            </div>
        </div>
    </div>

    <section class="mt-12 grid gap-8 lg:grid-cols-2">
        <div>
            <h2 class="mb-3 font-serif text-2xl font-bold text-casca-escura">Avaliações sensoriais ({{ $fermentacao->avaliacoes->count() }})</h2>
            <div class="space-y-3">
                @forelse ($fermentacao->avaliacoes as $avaliacao)
                    <div class="rounded-2xl bg-white p-4">
                        <div class="flex items-start justify-between">
                            <p class="font-semibold">{{ $avaliacao->autor->name }}</p>
                            <p class="font-serif text-2xl font-bold text-fermento">{{ number_format($avaliacao->media(), 1, ',', '') }}</p>
                        </div>
                        <div class="mt-2 grid grid-cols-3 gap-2 text-xs">
                            <span>Sabor <x-estrelas :nota="$avaliacao->nota_sabor" /></span>
                            <span>Textura <x-estrelas :nota="$avaliacao->nota_textura" /></span>
                            <span>Aroma <x-estrelas :nota="$avaliacao->nota_aroma" /></span>
                        </div>
                        @if ($avaliacao->comentario)
                            <p class="mt-2 text-sm text-casca/80">"{{ $avaliacao->comentario }}"</p>
                        @endif
                        @can('delete', $avaliacao)
                            <form method="POST" action="{{ route('avaliacoes.destroy', $avaliacao) }}" class="mt-2">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-700 hover:underline">remover</button>
                            </form>
                        @endcan
                    </div>
                @empty
                    <p class="rounded-2xl bg-white p-4 text-sm text-casca/70">Ninguém avaliou esta fornada ainda.</p>
                @endforelse
            </div>
        </div>

        @can('avaliar', $fermentacao)
            <div>
                <h2 class="mb-3 font-serif text-2xl font-bold text-casca-escura">Avaliar esta fornada</h2>
                <form method="POST" action="{{ route('avaliacoes.store', $fermentacao) }}" class="space-y-4 rounded-2xl bg-white p-6" novalidate>
                    @csrf
                    @foreach (['nota_sabor' => 'Sabor', 'nota_textura' => 'Textura', 'nota_aroma' => 'Aroma'] as $campo => $rotulo)
                        <div>
                            <p class="mb-1 text-sm font-semibold text-casca-escura">{{ $rotulo }}</p>
                            <div class="flex gap-2">
                                @for ($n = 1; $n <= 5; $n++)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="{{ $campo }}" value="{{ $n }}" class="peer sr-only" @checked((int) old($campo) === $n)>
                                        <span class="flex h-10 w-10 items-center justify-center rounded-full border border-casca/20 font-mono peer-checked:bg-fermento peer-checked:text-white">{{ $n }}</span>
                                    </label>
                                @endfor
                            </div>
                            @error($campo) <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                    <div>
                        <label for="comentario" class="mb-1 block text-sm font-semibold text-casca-escura">Comentário</label>
                        <textarea id="comentario" name="comentario" rows="2" class="w-full rounded-lg border border-casca/20 px-3 py-2">{{ old('comentario') }}</textarea>
                        @error('comentario') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <x-botao>Enviar avaliação</x-botao>
                </form>
            </div>
        @endcan
    </section>
</x-layouts.app>
