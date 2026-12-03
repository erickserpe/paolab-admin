<x-layouts.app titulo="Cadastro">
    <div class="mx-auto mt-10 max-w-md rounded-3xl bg-white p-10 shadow-sm">
        <h1 class="font-serif text-3xl font-bold text-casca-escura">Criar conta de padeiro</h1>
        <p class="mt-1 text-sm text-casca/70">Registre suas fornadas e avalie as dos colegas.</p>

        <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
            @csrf
            <x-campo nome="name" rotulo="Nome" autofocus />
            <x-campo nome="email" rotulo="E-mail" tipo="email" />
            <x-campo nome="password" rotulo="Senha" tipo="password" ajuda="Mínimo de 8 caracteres." />
            <x-campo nome="password_confirmation" rotulo="Confirme a senha" tipo="password" />
            <x-botao class="w-full justify-center">Cadastrar</x-botao>
        </form>

        <p class="mt-6 text-center text-sm">
            Já tem conta? <a href="{{ route('login') }}" class="font-semibold text-casca underline">Entrar</a>
        </p>
    </div>
</x-layouts.app>
