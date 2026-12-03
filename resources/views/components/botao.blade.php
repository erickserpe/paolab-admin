@props(['variante' => 'primario'])
<button {{ $attributes->merge(['type' => 'submit'])->class([
    'inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold transition',
    'bg-casca text-farinha hover:bg-casca-escura' => $variante === 'primario',
    'border border-casca/30 text-casca-escura hover:bg-miolo' => $variante === 'secundario',
    'text-red-700 hover:bg-red-50' => $variante === 'perigo',
]) }}>{{ $slot }}</button>
