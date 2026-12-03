{{-- Campo de formulário reutilizável: label + input + mensagem de erro --}}
@props(['nome', 'rotulo', 'tipo' => 'text', 'valor' => null, 'ajuda' => null])
<div>
    <label for="{{ $nome }}" class="mb-1 block text-sm font-semibold text-casca-escura">{{ $rotulo }}</label>
    <input id="{{ $nome }}" name="{{ $nome }}" type="{{ $tipo }}"
        @if ($tipo !== 'file' && $tipo !== 'password') value="{{ old($nome, $valor) }}" @endif
        {{ $attributes->class([
            'w-full rounded-lg border bg-white px-3 py-2 outline-none transition focus:ring-2 focus:ring-fermento/40',
            'border-red-500' => $errors->has($nome),
            'border-casca/20' => ! $errors->has($nome),
        ]) }}>
    @if ($ajuda)
        <p class="mt-1 text-xs text-casca/70">{{ $ajuda }}</p>
    @endif
    @error($nome)
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
