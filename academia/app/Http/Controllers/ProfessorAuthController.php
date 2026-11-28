<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfessorAuthController extends Controller
{
    public function create(): View
    {
        return view('auth.professor-login');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $professor = Professor::where(
            'email',
            mb_strtolower(trim($dados['email']))
        )->first();

        if (! $professor || ! Hash::check($dados['password'], $professor->senha)) {
            return back()->withErrors(['email' => 'E-mail ou senha inválidos.'])->withInput();
        }

        $request->session()->regenerate();
        $request->session()->put('fitness_professor_id', $professor->id);
        $request->session()->put('fitness_professor_nome', $professor->nome);

        return redirect()->route('professor.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget(['fitness_professor_id', 'fitness_professor_nome']);
        $request->session()->regenerateToken();

        return redirect()->route('professor.login');
    }

    public function dashboard(Request $request): View
    {
        $professor = Professor::findOrFail($request->session()->get('fitness_professor_id'));

        return view('auth.professor-dashboard', ['professor' => $professor]);
    }

    public function registerCreate(): View
    {
        return view('auth.professor-register');
    }

    public function registerStore(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:254', 'unique:professores,email'],
            'telefone' => ['required', 'string', 'max:50'],
            'especialidade' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        Professor::create([
            'nome' => $dados['nome'],
            'email' => mb_strtolower(trim($dados['email'])),
            'telefone' => $dados['telefone'],
            'especialidade' => $dados['especialidade'],
            'senha' => Hash::make($dados['password']),
        ]);

        return redirect()->route('professor.login')->with('status', 'Cadastro realizado com sucesso.');
    }

    public function adminIndex(): View
    {
        return view('admin.members', [
            'title' => 'Professores cadastrados',
            'members' => Professor::query()->latest()->get(),
            'destroyRoute' => 'admin.professores-cadastrados.destroy',
        ]);
    }

    public function adminDestroy(Professor $professor): RedirectResponse
    {
        $professor->delete();

        return redirect()->route('admin.professores-cadastrados.index')->with('status', 'Professor excluído com sucesso.');
    }
}
