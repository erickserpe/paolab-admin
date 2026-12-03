<x-layouts.app titulo="Nova farinha">
    <h1 class="mb-6 font-serif text-4xl font-bold text-casca-escura">Nova farinha</h1>
    <form method="POST" action="{{ route('farinhas.store') }}" class="max-w-2xl rounded-2xl bg-white p-8" novalidate>
        @csrf
        @include('farinhas._form')
        <div class="mt-8 flex gap-2">
            <x-botao>Salvar</x-botao>
            <a href="{{ route('farinhas.index') }}" class="rounded-lg px-4 py-2 text-sm text-casca hover:bg-miolo">Cancelar</a>
        </div>
    </form>
</x-layouts.app>
