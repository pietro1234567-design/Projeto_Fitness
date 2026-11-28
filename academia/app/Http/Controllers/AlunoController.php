<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Models\Aluno;

class AlunoController extends Controller
{
    public function index(): View
    {
        return $this->create();
    }

    public function create(): View
    {
        return view('alunos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:254', 'unique:alunos,email'],
            'telefone' => ['required', 'string', 'max:50'],
            'password' => 'required|string|min:6',
        ], [
            'nome.required' => 'O nome é obrigatório.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Informe um e-mail válido.',
            'telefone.required' => 'O telefone é obrigatório.',
            'password.required' => 'A senha é obrigatória.',
            'password.min' => 'A senha deve ter pelo menos 6 caracteres.',
        ]);

        DB::insert(
            'INSERT INTO alunos (nome, email, telefone, senha) VALUES (?, ?, ?, ?)',
            [
                $dados['nome'],
                mb_strtolower(trim($dados['email'])),
                $dados['telefone'],
                Hash::make($dados['password']),
            ]
        );

        return redirect()->route('alunos.create')
            ->with('status', 'Aluno cadastrado com sucesso!');
    }

    public function adminIndex(): View
    {
        return view('admin.members', [
            'title' => 'Alunos cadastrados',
            'members' => Aluno::query()->orderByDesc('id')->get(),
            'destroyRoute' => 'admin.alunos.destroy',
        ]);
    }

    public function adminDestroy(Aluno $aluno): RedirectResponse
    {
        $aluno->delete();

        return redirect()->route('admin.alunos.index')->with('status', 'Aluno excluído com sucesso.');
    }
}
