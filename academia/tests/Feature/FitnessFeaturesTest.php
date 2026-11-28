<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class FitnessFeaturesTest extends TestCase
{
    private string $dataPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dataPath = storage_path('framework/testing/fitness-'.Str::uuid());
        File::ensureDirectoryExists($this->dataPath);

        config([
            'fitness.data_path' => $this->dataPath,
            'fitness.admin_password' => 'test-admin-password',
        ]);

        $this->writeCollection('teachers', [
            [
                'id' => 'teacher-one',
                'slug' => 'carla-mendes',
                'name' => 'Carla Mendes',
                'photo' => 'https://example.com/carla.jpg',
                'specialties' => ['Funcional'],
                'biography' => 'Treino com propósito.',
                'active' => true,
            ],
            [
                'id' => 'teacher-hidden',
                'slug' => 'professor-inativo',
                'name' => 'Professor Inativo',
                'photo' => null,
                'specialties' => ['Pilates'],
                'biography' => 'Perfil oculto.',
                'active' => false,
            ],
        ]);

        $this->writeCollection('plans', [[
            'id' => 'plan-one',
            'slug' => 'essencial',
            'name' => 'Essencial',
            'description' => 'Para começar.',
            'price' => 79.9,
            'periodicity' => 'mensal',
            'benefits' => ['Musculação', 'Avaliação física'],
            'active' => true,
        ]]);

        $this->writeCollection('modalities', [[
            'id' => 'modality-one',
            'slug' => 'funcional',
            'name' => 'Funcional',
            'description' => 'Movimento para todo mundo.',
            'details' => 'Aula dinâmica.',
            'image' => 'https://example.com/funcional.jpg',
            'active' => true,
        ]]);

        $this->writeCollection('classes', [$this->scheduledClass()]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->dataPath);

        parent::tearDown();
    }

    public function test_public_pages_show_active_catalogs_and_hide_inactive_teachers(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('You versus yesterday.')
            ->assertSee('Essencial');

        $this->get('/professores')
            ->assertOk()
            ->assertSee('Carla Mendes')
            ->assertDontSee('Professor Inativo');

        $this->get('/professores/carla-mendes')
            ->assertOk()
            ->assertSee('Treino com propósito.');

        $this->get('/professores/professor-inativo')->assertNotFound();
        $this->get('/planos/essencial')->assertOk()->assertSee('R$');
        $this->get('/modalidades/funcional')->assertOk()->assertSee('Aula dinâmica.');
    }

    public function test_admin_login_is_required_and_catalog_changes_are_saved_to_json(): void
    {
        $this->get('/admin/professores')
            ->assertRedirect(route('admin.login'));

        $this->from('/admin/login')
            ->post('/admin/login', ['password' => 'incorrect'])
            ->assertSessionHasErrors('password');

        $this->post('/admin/login', ['password' => 'test-admin-password'])
            ->assertRedirect(route('admin.professores.index'));

        $this->post(route('admin.professores.store'), [
            'name' => 'Rafael Souza',
            'photo' => 'https://example.com/rafael.jpg',
            'specialties_text' => "Spinning\nCondicionamento",
            'biography' => 'Professor de ciclismo indoor.',
            'active' => '1',
        ])->assertRedirect(route('admin.professores.index'));

        $this->get(route('admin.professores.create'))->assertOk();
        $this->get(route('admin.professores.edit', 'rafael-souza'))->assertOk();
        $this->get(route('admin.planos.create'))->assertOk();
        $this->get(route('admin.modalidades.create'))->assertOk();
        $this->get(route('admin.aulas.index'))->assertOk();

        $records = json_decode(File::get($this->dataPath.'/teachers.json'), true, flags: JSON_THROW_ON_ERROR);

        $this->assertCount(3, $records);
        $this->assertSame('rafael-souza', $records[2]['slug']);
        $this->assertSame(['Spinning', 'Condicionamento'], $records[2]['specialties']);

        $this->post(route('admin.modalidades.store'), [
            'name' => 'fUnCiOnAl',
            'description' => 'Modalidade duplicada.',
            'details' => '',
            'image' => 'https://example.com/funcional.jpg',
            'active' => '1',
        ])->assertSessionHasErrors('name');

        $modalities = json_decode(File::get($this->dataPath.'/modalities.json'), true, flags: JSON_THROW_ON_ERROR);

        $this->assertCount(1, $modalities);
    }

    public function test_booking_is_saved_and_can_be_cancelled_to_release_the_spot(): void
    {
        $response = $this->post('/agendamentos', [
            'class_id' => 'class-one',
            'name' => 'Ana Souza',
            'email' => 'ana@example.com',
        ]);

        $response->assertRedirect(route('agendamentos.confirmacao'))
            ->assertSessionHas('booking_confirmation');

        $booking = $response->getSession()->get('booking_confirmation');

        $this->get('/agendamentos/confirmacao')->assertOk()->assertSee('Sua vaga');

        $this->post('/agendamentos/cancelar', ['booking_token' => $booking['token']])
            ->assertRedirect(route('agendamentos.index'))
            ->assertSessionMissing('booking_confirmation');

        $classes = json_decode(File::get($this->dataPath.'/classes.json'), true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('cancelled', $classes[0]['bookings'][0]['status']);
        $this->assertSame(2, $classes[0]['capacity'] - collect($classes[0]['bookings'])
            ->where('status', 'confirmed')
            ->count());
    }

    public function test_booking_rejects_duplicate_full_cancelled_and_past_classes(): void
    {
        $class = $this->scheduledClass();
        $class['capacity'] = 1;
        $class['bookings'] = [[
            'id' => 'existing-booking',
            'token' => Str::random(48),
            'name' => 'Ana Souza',
            'email' => 'ana@example.com',
            'status' => 'confirmed',
            'created_at' => now()->toIso8601String(),
        ]];
        $this->writeCollection('classes', [$class]);

        $this->post('/agendamentos', [
            'class_id' => 'class-one',
            'name' => 'Ana Souza',
            'email' => 'ANA@example.com',
        ])->assertSessionHasErrors('email');

        $this->post('/agendamentos', [
            'class_id' => 'class-one',
            'name' => 'Outra pessoa',
            'email' => 'outra@example.com',
        ])->assertSessionHasErrors('class_id');

        $class['status'] = 'cancelled';
        $class['bookings'] = [];
        $this->writeCollection('classes', [$class]);

        $this->post('/agendamentos', [
            'class_id' => 'class-one',
            'name' => 'Outra pessoa',
            'email' => 'outra@example.com',
        ])->assertSessionHasErrors('class_id');

        $class['status'] = 'scheduled';
        $class['date'] = now()->subDay()->toDateString();
        $this->writeCollection('classes', [$class]);

        $this->post('/agendamentos', [
            'class_id' => 'class-one',
            'name' => 'Outra pessoa',
            'email' => 'outra@example.com',
        ])->assertSessionHasErrors('class_id');
    }

    public function test_cancellation_after_class_starts_shows_an_error_on_the_confirmation_page(): void
    {
        $response = $this->post('/agendamentos', [
            'class_id' => 'class-one',
            'name' => 'Ana Souza',
            'email' => 'ana@example.com',
        ]);
        $booking = $response->getSession()->get('booking_confirmation');

        $this->get('/agendamentos/confirmacao')->assertOk();
        $this->travelTo(now()->addDays(3));

        $this->from('/agendamentos/confirmacao')
            ->post('/agendamentos/cancelar', ['booking_token' => $booking['token']])
            ->assertRedirect('/agendamentos/confirmacao')
            ->assertSessionHas('booking_error', 'Não é possível cancelar uma aula já realizada ou iniciada.');

        $this->get('/agendamentos/confirmacao')
            ->assertOk()
            ->assertSee('Não é possível cancelar uma aula já realizada ou iniciada.');
    }

    public function test_admin_login_explains_when_a_password_has_not_been_configured(): void
    {
        config(['fitness.admin_password' => null]);

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('FITNESS_ADMIN_PASSWORD')
            ->assertSee('disabled', false);
    }

    private function scheduledClass(): array
    {
        return [
            'id' => 'class-one',
            'name' => 'Funcional da manhã',
            'modality_id' => 'modality-one',
            'teacher_id' => 'teacher-one',
            'date' => now()->addDays(2)->toDateString(),
            'time' => '23:59',
            'capacity' => 2,
            'status' => 'scheduled',
            'bookings' => [],
        ];
    }

    private function writeCollection(string $collection, array $records): void
    {
        File::put(
            $this->dataPath.'/'.$collection.'.json',
            json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        );
    }
}
