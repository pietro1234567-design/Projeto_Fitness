<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlunoRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_registration_form_is_available(): void
    {
        $this->get(route('alunos.create'))
            ->assertOk()
            ->assertSee('Nome completo')
            ->assertSee('E-mail')
            ->assertSee('Telefone');
    }

    public function test_student_registration_is_saved_to_the_database(): void
    {
        $this->post(route('alunos.store'), [
            'nome' => 'Ana Souza',
            'email' => 'ana@example.com',
            'telefone' => '(11) 99999-1234',
        ])->assertRedirect(route('alunos.create'))
            ->assertSessionHas('status', 'Aluno cadastrado com sucesso!');

        $this->assertDatabaseHas('alunos', [
            'nome' => 'Ana Souza',
            'email' => 'ana@example.com',
            'telefone' => '(11) 99999-1234',
        ]);
    }

    public function test_student_registration_requires_valid_fields(): void
    {
        $this->from(route('alunos.create'))
            ->post(route('alunos.store'), [
                'nome' => '',
                'email' => 'email-invalido',
                'telefone' => '',
            ])
            ->assertRedirect(route('alunos.create'))
            ->assertSessionHasErrors(['nome', 'email', 'telefone']);

        $this->assertDatabaseCount('alunos', 0);
    }
}
