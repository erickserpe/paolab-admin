<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Informe seu nome.',
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',
            'password.required' => 'Crie uma senha.',
            'password.confirmed' => 'As senhas não conferem.',
            'password.min' => 'A senha precisa ter pelo menos 8 caracteres.',
        ]);

        // Todo cadastro público entra como padeiro; admin só via seeder/painel
        $user = User::create([...$dados, 'role' => User::ROLE_PADEIRO]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('sucesso', 'Bem-vindo ao PaoLab, '.$user->name.'!');
    }
}
