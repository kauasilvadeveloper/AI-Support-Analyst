<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Recebe requisição GET para a tela de login.
     * Apenas carrega a view correspondente.
     * Retorna a view auth.login.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Recebe e-mail e senha enviados no formulário de login.
     * Valida os campos e tenta autenticar a sessão com Auth::attempt.
     * Regenera a sessão e redireciona conforme o papel (agent/customer), ou devolve erro.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'As credenciais informadas estão incorretas.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    /**
     * Recebe requisição GET para a tela de cadastro de cliente.
     * Apenas carrega a view correspondente.
     * Retorna a view auth.register.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Recebe nome, e-mail e senha confirmada do novo cliente.
     * Valida os dados, força role='customer' por segurança e cria o registro no banco.
     * Autentica o usuário recém-criado e redireciona para o dashboard.
     */
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/dashboard');
    }

    /**
     * Recebe requisição POST para encerrar a sessão do usuário.
     * Executa logout, invalida a sessão atual e regenera o token CSRF.
     * Redireciona o usuário para a tela de login.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
