<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AlunoAuthController extends Controller
{
    public function create(): View
    {
        return view('auth.aluno-login');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $aluno = Aluno::where(
            'email',
            mb_strtolower(trim($dados['email']))
        )->first();

        if (! $aluno || ! Hash::check($dados['password'], $aluno->senha)) {
            return back()->withErrors(['email' => 'E-mail ou senha inválidos.'])->withInput();
        }

        $request->session()->regenerate();
        $request->session()->put('fitness_aluno_id', $aluno->id);
        $request->session()->put('fitness_aluno_nome', $aluno->nome);

        return redirect()->route('aluno.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget(['fitness_aluno_id', 'fitness_aluno_nome']);
        $request->session()->regenerateToken();

        return redirect()->route('aluno.login');
    }

    public function dashboard(Request $request): View
    {
        $aluno = Aluno::findOrFail($request->session()->get('fitness_aluno_id'));

        return view('auth.aluno-dashboard', ['aluno' => $aluno]);
    }
}
