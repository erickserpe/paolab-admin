@props(['rotulo', 'valor', 'sufixo' => ''])
<div class="rounded-2xl bg-miolo p-5">
    <p class="font-mono text-xs uppercase tracking-wider text-casca/70">{{ $rotulo }}</p>
    <p class="mt-2 font-serif text-4xl font-bold text-casca-escura">{{ $valor }}<span class="text-xl">{{ $sufixo }}</span></p>
</div>
