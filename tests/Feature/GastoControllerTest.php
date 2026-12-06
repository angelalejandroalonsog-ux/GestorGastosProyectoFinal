<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Gasto;
use App\Models\Categoria;
use App\Mail\ReporteGastos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class GastoControllerTest extends TestCase
{
    use RefreshDatabase;

    // 1. Un visitante no puede acceder al sistema.

    public function test_visitante_no_puede_ver_gastos(): void
    {
        $response = $this->get(route('gastos.index'));

        $response->assertRedirect(route('login'));
    }

    // 2. Un usuario puede consultar sus gastos.

    public function test_usuario_puede_listar_sus_gastos(): void
    {
        $usuario = User::factory()->create();

        Gasto::factory()->create([
            'user_id' => $usuario->id,
            'descripcion' => 'Compra de libros',
        ]);

        Gasto::factory()->create([
            'descripcion' => 'Gasto de otro usuario',
        ]);

        $response = $this->actingAs($usuario)
            ->get(route('gastos.index'));

        $response->assertOk();
        $response->assertViewIs('gastos.index');
        $response->assertSee('Compra de libros');
        $response->assertDontSee('Gasto de otro usuario');
    }

    // 3. El formulario de registro funciona.

    public function test_usuario_puede_ver_formulario(): void
    {
        $usuario = User::factory()->create();

        Categoria::factory()->create([
            'nombre' => 'Alimentación',
        ]);

        $response = $this->actingAs($usuario)
            ->get(route('gastos.create'));

        $response->assertOk();
        $response->assertViewIs('gastos.create');
        $response->assertSee('Alimentación');
    }

    // 4. Un usuario puede registrar un gasto.

    public function test_usuario_puede_crear_gasto(): void
    {
        $usuario = User::factory()->create();

        $categoria1 = Categoria::factory()->create();
        $categoria2 = Categoria::factory()->create();

        $response = $this->actingAs($usuario)
            ->post(route('gastos.store'), [
                'fecha' => now()->toDateString(),
                'descripcion' => 'Compra de supermercado',
                'forma_pago' => 'debito',
                'monto' => 250.50,
                'categorias' => [
                    $categoria1->id,
                    $categoria2->id,
                ],
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('gastos.index'));

        $this->assertDatabaseHas('gastos', [
            'user_id' => $usuario->id,
            'descripcion' => 'Compra de supermercado',
            'monto' => 250.50,
        ]);

        $gasto = Gasto::firstOrFail();

        $this->assertDatabaseHas('categoria_gasto', [
            'gasto_id' => $gasto->id,
            'categoria_id' => $categoria1->id,
        ]);

        $this->assertDatabaseHas('categoria_gasto', [
            'gasto_id' => $gasto->id,
            'categoria_id' => $categoria2->id,
        ]);
    }

    // 5. Un usuario puede consultar los detalles.

    public function test_usuario_puede_ver_detalle(): void
    {
        $usuario = User::factory()->create();

        $gasto = Gasto::factory()->create([
            'user_id' => $usuario->id,
            'descripcion' => 'Pago de transporte',
        ]);

        $response = $this->actingAs($usuario)
            ->get(route('gastos.show', $gasto));

        $response->assertOk();
        $response->assertViewIs('gastos.show');
        $response->assertSee('Pago de transporte');
    }

    // 6. Un usuario puede editar sus gastos.

    public function test_usuario_puede_editar_gasto(): void
    {
        $usuario = User::factory()->create();
        $categoria = Categoria::factory()->create();

        $gasto = Gasto::factory()->create([
            'user_id' => $usuario->id,
        ]);

        $this->actingAs($usuario)
            ->get(route('gastos.edit', $gasto))
            ->assertOk()
            ->assertViewIs('gastos.edit');

        $response = $this->patch(
            route('gastos.update', $gasto),
            [
                'fecha' => now()->toDateString(),
                'descripcion' => 'Gasto actualizado',
                'forma_pago' => 'credito',
                'monto' => 500.75,
                'categorias' => [$categoria->id],
            ]
        );

        $response->assertSessionHasNoErrors();

        $response->assertRedirect(
            route('gastos.show', $gasto)
        );

        $this->assertDatabaseHas('gastos', [
            'id' => $gasto->id,
            'descripcion' => 'Gasto actualizado',
            'monto' => 500.75,
        ]);
    }

    // 7. El borrado lógico funciona.

    public function test_usuario_puede_eliminar_gasto(): void
    {
        $usuario = User::factory()->create();

        $gasto = Gasto::factory()->create([
            'user_id' => $usuario->id,
        ]);

        $response = $this->actingAs($usuario)
            ->delete(route('gastos.destroy', $gasto));

        $response->assertRedirect(route('gastos.index'));

        $this->assertSoftDeleted('gastos', [
            'id' => $gasto->id,
        ]);
    }

    // 8. Las validaciones rechazan datos incorrectos.

    public function test_validacion_de_gastos(): void
    {
        $usuario = User::factory()->create();

        $response = $this->actingAs($usuario)
            ->post(route('gastos.store'), [
                'fecha' => 'fecha incorrecta',
                'descripcion' => '',
                'forma_pago' => 'incorrecto',
                'monto' => -100,
                'categorias' => [],
            ]);

        $response->assertSessionHasErrors([
            'fecha',
            'descripcion',
            'forma_pago',
            'monto',
            'categorias',
        ]);

        $this->assertDatabaseCount('gastos', 0);
    }

    // 9. Un usuario no puede acceder a gastos ajenos.

    public function test_usuario_no_puede_acceder_a_gasto_ajeno(): void
    {
        $propietario = User::factory()->create();
        $otroUsuario = User::factory()->create();

        $gasto = Gasto::factory()->create([
            'user_id' => $propietario->id,
        ]);

        $this->actingAs($otroUsuario);

        $this->get(route('gastos.show', $gasto))
            ->assertForbidden();

        $this->get(route('gastos.edit', $gasto))
            ->assertForbidden();

        $this->patch(route('gastos.update', $gasto), [])
            ->assertForbidden();

        $this->delete(route('gastos.destroy', $gasto))
            ->assertForbidden();

        $this->get(route('gastos.imagen', $gasto))
            ->assertForbidden();

        $this->assertDatabaseHas('gastos', [
            'id' => $gasto->id,
            'deleted_at' => null,
        ]);
    }

    // 10. Se puede almacenar y eliminar una imagen.

    public function test_carga_y_eliminacion_de_imagen(): void
    {
        Storage::fake('local');

        $usuario = User::factory()->create();
        $categoria = Categoria::factory()->create();

        $imagen = UploadedFile::fake()
            ->image('comprobante.png');

        $response = $this->actingAs($usuario)
            ->post(route('gastos.store'), [
                'fecha' => now()->toDateString(),
                'descripcion' => 'Gasto con comprobante',
                'forma_pago' => 'efectivo',
                'monto' => 100,
                'categorias' => [$categoria->id],
                'imagen' => $imagen,
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('gastos.index'));

        $gasto = Gasto::firstOrFail();

        $ruta = $gasto->imagen;

        $this->assertNotEmpty($ruta);

        Storage::disk('local')->assertExists($ruta);

        $this->get(route('gastos.imagen', $gasto))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->delete(route('gastos.destroy', $gasto))
            ->assertRedirect(route('gastos.index'));

        Storage::disk('local')->assertMissing($ruta);

        $this->assertSoftDeleted($gasto);
    }

    // 11. El usuario puede solicitar un reporte mensual.

    public function test_envio_de_reporte_mensual(): void
    {
        Mail::fake();

        $usuario = User::factory()->create();

        $fecha = now('America/Mexico_City');

        $gasto = Gasto::factory()->create([
            'user_id' => $usuario->id,
            'fecha' => $fecha->toDateString(),
            'monto' => 250,
        ]);

        Gasto::factory()->create([
            'user_id' => $usuario->id,
            'fecha' => $fecha->copy()
                ->subMonthNoOverflow()->toDateString(),
            'monto' => 500,
        ]);

        Gasto::factory()->create([
            'fecha' => $fecha->toDateString(),
            'monto' => 999,
        ]);

        $response = $this->actingAs($usuario)
            ->post(route('gastos.reporte'));

        $response->assertRedirect(route('gastos.index'));

        Mail::assertSent(
            ReporteGastos::class,
            function ($correo) use ($usuario, $gasto) {
                return $correo->hasTo($usuario->email)
                    && $correo->gastos->count() === 1
                    && $correo->gastos->first()->id === $gasto->id
                    && (float) $correo->total === 250.0;
            }
        );
    }
}
