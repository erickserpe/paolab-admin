@props(['ativo' => false])
<a {{ $attributes->class([
    'rounded-lg px-3 py-1.5 transition',
    'bg-casca text-farinha' => $ativo,
    'text-casca-escura hover:bg-miolo' => ! $ativo,
]) }}>{{ $slot }}</a>
