<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="farinha_id" class="mb-1 block text-sm font-semibold text-casca-escura">Farinha</label>
        <select id="farinha_id" name="farinha_id" class="w-full rounded-lg border bg-white px-3 py-2 {{ $errors->has('farinha_id') ? 'border-red-500' : 'border-casca/20' }}">
            <option value="">Selecione...</option>
            @foreach ($farinhas as $farinha)
                <option value="{{ $farinha->id }}" @selected((string) old('farinha_id', $fermentacao->farinha_id) === (string) $farinha->id)>
                    {{ $farinha->nome }} ({{ $farinha->tipo }}, {{ $farinha->teor_proteina }}% proteína)
                </option>
            @endforeach
        </select>
        @error('farinha_id') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
    </div>

    <x-campo nome="data_inicio" rotulo="Início da fermentação" tipo="datetime-local"
        :valor="$fermentacao->data_inicio?->format('Y-m-d\TH:i')" />
    <x-campo nome="hidratacao_percentual" rotulo="Hidratação (%)" tipo="number" step="0.1"
        :valor="$fermentacao->hidratacao_percentual" ajuda="Água ÷ farinha × 100. Ex.: 75" class="font-mono" />
    <x-campo nome="temperatura_ambiente" rotulo="Temperatura ambiente (°C)" tipo="number" step="0.1"
        :valor="$fermentacao->temperatura_ambiente" class="font-mono" />
    <x-campo nome="tempo_fermentacao_horas" rotulo="Tempo de fermentação (h)" tipo="number" step="0.5"
        :valor="$fermentacao->tempo_fermentacao_horas" class="font-mono" />

    <div class="sm:col-span-2">
        <x-campo nome="foto" rotulo="Foto da fornada" tipo="file" accept="image/*"
            ajuda="JPG, PNG ou WEBP até 2 MB. {{ $fermentacao->foto_path ? 'Enviar uma nova substitui a atual.' : '' }}" />
    </div>

    <div class="sm:col-span-2">
        <label for="observacoes" class="mb-1 block text-sm font-semibold text-casca-escura">Observações</label>
        <textarea id="observacoes" name="observacoes" rows="3" placeholder="Como foi a dobra, o forno, a pestana..."
            class="w-full rounded-lg border border-casca/20 bg-white px-3 py-2">{{ old('observacoes', $fermentacao->observacoes) }}</textarea>
        @error('observacoes') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
    </div>
</div>
