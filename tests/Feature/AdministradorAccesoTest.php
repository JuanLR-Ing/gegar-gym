<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdministradorAccesoTest extends TestCase
{
    private bool $transaccionIniciada = false;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('pgsql', config('database.default'));

        $this->assertSame(
            'gegar_gym_pruebas',
            DB::selectOne(
                'SELECT current_database() AS base'
            )->base
        );

        DB::beginTransaction();

        $this->transaccionIniciada = true;
    }

    protected function tearDown(): void
    {
        try {
            if ($this->transaccionIniciada) {
                DB::rollBack();
            }
        } finally {
            parent::tearDown();
        }
    }

    private function datosValidos(): array
    {
        return [
            'name' => 'Prueba Backend',
            'username' => 'PruebaBackend',
            'numero_documento' => '6666666666',
            'telefono' => '0000000000',
            'password' => 'Temporal123',
            'password_confirmation' => 'Temporal123',
        ];
    }

    public function test_invitado_no_puede_crear_administradores(): void
    {
        $cantidadInicial = User::count();

        $this->post(
            route('administradores.store'),
            $this->datosValidos()
        )->assertRedirect(route('gegar.login'));

        $this->assertSame(
            $cantidadInicial,
            User::count()
        );
    }

        public function test_registro_inicial_bloqueado_si_existen_usuarios(): void
        {
        User::factory()->create();

    $cantidadInicial = User::count();

        $this->assertGreaterThan(0, $cantidadInicial);

        $this->postJson(
            route('administradores.inicial.store'),
            $this->datosValidos()
        )->assertForbidden();

        $this->assertSame(
            $cantidadInicial,
            User::count()
        );
    }

    public function test_backend_rechaza_datos_invalidos(): void
    {
        $administrador = User::factory()->create();

        $this->actingAs($administrador);

        $cantidadInicial = User::count();

        $casos = [
            ['name', ''],
            ['username', 'Usuario@Incorrecto'],
            ['username', 'Usuario Incorrecto'],
            ['username', ' UsuarioIncorrecto'],
            ['username', 'ABC'],
            ['username', $administrador->username],
            ['numero_documento', $administrador->numero_documento],
            ['telefono', '123456789'],
            ['telefono', '123456789A'],
            ['password', '1234567'],
            ['password_confirmation', 'Diferente123'],
        ];

        foreach ($casos as [$campo, $valor]) {
            $datos = $this->datosValidos();

            $datos[$campo] = $valor;

            $this->postJson(
                route('administradores.store'),
                $datos
            )
                ->assertUnprocessable()
                ->assertJsonValidationErrors($campo);

            $this->assertSame(
                $cantidadInicial,
                User::count()
            );
        }
    }
}
