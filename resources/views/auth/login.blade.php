<x-layouts.app titulo="Entrar">
    <div class="mx-auto mt-10 grid max-w-4xl overflow-hidden rounded-3xl bg-white shadow-sm md:grid-cols-2">
        <div class="hidden flex-col justify-between bg-casca-escura p-10 text-farinha md:flex">
            <p class="font-serif text-4xl font-bold leading-tight">Pão<span class="text-fermento">Lab</span></p>
            <div>
                <p class="font-serif text-2xl">"Fermentação é paciência com método."</p>
                <p class="mt-3 font-mono text-xs uppercase tracking-widest text-farinha/60">painel do padeiro artesanal</p>
            </div>
        </div>

        <div class="p-10">
            <h1 class="font-serif text-3xl font-bold text-casca-escura">Entrar</h1>
            <p class="mt-1 text-sm text-casca/70">Acesse o painel com seu e-mail e senha.</p>

            <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                @csrf
                <x-campo nome="email" rotulo="E-mail" tipo="email" autofocus />
                <x-campo nome="password" rotulo="Senha" tipo="password" />

                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remember" class="accent-casca"> Lembrar de mim
                </label>

                <x-botao class="w-full justify-center">Entrar</x-botao>
            </form>

            <p class="mt-6 text-center text-sm">
                Ainda não tem conta? <a href="{{ route('register') }}" class="font-semibold text-casca underline">Cadastre-se</a>
            </p>
        </div>
    </div>
</x-layouts.app>
