<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <x-campo nome="nome" rotulo="Nome" :valor="$farinha->nome" placeholder="Ex.: Tipo 1 Orgânica" />
    </div>

    <div>
        <label for="tipo" class="mb-1 block text-sm font-semibold text-casca-escura">Tipo</label>
        <select id="tipo" name="tipo" class="w-full rounded-lg border bg-white px-3 py-2 {{ $errors->has('tipo') ? 'border-red-500' : 'border-casca/20' }}">
            <option value="">Selecione...</option>
            @foreach (App\Models\Farinha::TIPOS as $tipo)
                <option value="{{ $tipo }}" @selected(old('tipo', $farinha->tipo) === $tipo)>{{ $tipo }}</option>
            @endforeach
        </select>
        @error('tipo') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
    </div>

    <x-campo nome="teor_proteina" rotulo="Teor de proteína (%)" tipo="number" step="0.1" :valor="$farinha->teor_proteina" ajuda="Entre 5% e 20%." class="font-mono" />

    <div class="sm:col-span-2">
        <label for="observacoes" class="mb-1 block text-sm font-semibold text-casca-escura">Observações</label>
        <textarea id="observacoes" name="observacoes" rows="3" class="w-full rounded-lg border border-casca/20 bg-white px-3 py-2">{{ old('observacoes', $farinha->observacoes) }}</textarea>
        @error('observacoes') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
    </div>
</div>
