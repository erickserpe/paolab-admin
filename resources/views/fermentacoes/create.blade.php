<x-layouts.app titulo="Registrar fornada">
    <h1 class="mb-6 font-serif text-4xl font-bold text-casca-escura">Registrar fornada</h1>
    <form method="POST" action="{{ route('fermentacoes.store') }}" enctype="multipart/form-data" class="max-w-2xl rounded-2xl bg-white p-8" novalidate>
        @csrf
        @include('fermentacoes._form')
        <div class="mt-8 flex gap-2">
            <x-botao>Salvar fornada</x-botao>
            <a href="{{ route('fermentacoes.index') }}" class="rounded-lg px-4 py-2 text-sm text-casca hover:bg-miolo">Cancelar</a>
        </div>
    </form>
</x-layouts.app>
