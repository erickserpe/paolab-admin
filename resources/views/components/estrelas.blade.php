@props(['nota'])
<span class="font-mono text-fermento" title="{{ $nota }}/5">{{ str_repeat('●', (int) round($nota)) }}<span class="text-casca/20">{{ str_repeat('●', 5 - (int) round($nota)) }}</span></span>
