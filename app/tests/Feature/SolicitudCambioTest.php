<?php

namespace Tests\Feature;

use App\Models\Proyecto;
use App\Models\SolicitudCambio;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SolicitudCambioTest extends TestCase
{
    use RefreshDatabase;

    private function crearSolicitud(Usuario $usuario): SolicitudCambio
    {
        $proyecto = Proyecto::create([
            'cliente_id' => $usuario->id,
            'nombre' => 'Proyecto de prueba',
            'descripcion' => 'Proyecto para comprobar los permisos',
            'presupuesto_inicial' => 1500,
            'fecha_entrega_prevista' => '2027-06-30',
        ]);

        return SolicitudCambio::create([
            'proyecto_id' => $proyecto->id,
            'solicitante_id' => $usuario->id,
            'titulo' => 'Solicitud de prueba',
            'descripcion' => 'Descripción de prueba',
            'estado' => 'pendiente',
        ]);
    }

    public function test_el_propietario_puede_consultar_su_solicitud(): void
    {
        $usuario = Usuario::factory()->create();
        $solicitud = $this->crearSolicitud($usuario);

        $this->actingAs($usuario)
            ->get(route('solicitudes-cambio.show', $solicitud))
            ->assertOk();
    }

    public function test_otro_usuario_no_puede_modificar_una_solicitud_ajena(): void
    {
        $propietario = Usuario::factory()->create();
        $otroUsuario = Usuario::factory()->create();
        $solicitud = $this->crearSolicitud($propietario);

        $this->actingAs($otroUsuario);

        $this->get(route('solicitudes-cambio.show', $solicitud))
            ->assertForbidden();

        $this->get(route('solicitudes-cambio.edit', $solicitud))
            ->assertForbidden();

        $this->put(route('solicitudes-cambio.update', $solicitud), [
            'titulo' => 'Título modificado',
            'descripcion' => 'Descripción modificada',
        ])->assertForbidden();

        $this->delete(route('solicitudes-cambio.destroy', $solicitud))
            ->assertForbidden();

        $this->assertDatabaseHas('solicitudes_cambio', [
            'id' => $solicitud->id,
            'titulo' => 'Solicitud de prueba',
        ]);
    }

    public function test_un_usuario_no_puede_solicitar_cambios_en_un_proyecto_ajeno(): void
    {
        $propietario = Usuario::factory()->create();
        $otroUsuario = Usuario::factory()->create();
        $solicitud = $this->crearSolicitud($propietario);

        $this->actingAs($otroUsuario)
            ->post(route('solicitudes-cambio.store'), [
                'proyecto_id' => $solicitud->proyecto_id,
                'titulo' => 'Solicitud ajena',
                'descripcion' => 'Prueba de permisos',
            ])->assertNotFound();

        $this->assertDatabaseCount('solicitudes_cambio', 1);
    }

    public function test_el_usuario_puede_crear_una_solicitud(): void
    {
        $usuario = Usuario::factory()->create();
        $solicitud = $this->crearSolicitud($usuario);

        $this->actingAs($usuario)
            ->post(route('solicitudes-cambio.store'), [
                'proyecto_id' => $solicitud->proyecto_id,
                'titulo' => 'Ampliar presupuesto',
                'descripcion' => 'Nueva funcionalidad',
            ])->assertRedirect(route('solicitudes-cambio.index'));

        $this->assertDatabaseHas('solicitudes_cambio', [
            'solicitante_id' => $usuario->id,
            'titulo' => 'Ampliar presupuesto',
            'estado' => 'pendiente',
        ]);
    }

    public function test_el_usuario_puede_editar_su_solicitud(): void
    {
        $usuario = Usuario::factory()->create();
        $solicitud = $this->crearSolicitud($usuario);

        $this->actingAs($usuario)
            ->put(route('solicitudes-cambio.update', $solicitud), [
                'titulo' => 'Título actualizado',
                'descripcion' => 'Descripción actualizada',
            ])->assertRedirect(route('solicitudes-cambio.index'));

        $this->assertDatabaseHas('solicitudes_cambio', [
            'id' => $solicitud->id,
            'titulo' => 'Título actualizado',
        ]);
    }

    public function test_el_usuario_puede_eliminar_su_solicitud(): void
    {
        $usuario = Usuario::factory()->create();
        $solicitud = $this->crearSolicitud($usuario);

        $this->actingAs($usuario)
            ->delete(route('solicitudes-cambio.destroy', $solicitud))
            ->assertRedirect(route('solicitudes-cambio.index'));

        $this->assertDatabaseMissing('solicitudes_cambio', [
            'id' => $solicitud->id,
        ]);
    }

    public function test_los_campos_son_obligatorios(): void
    {
        $usuario = Usuario::factory()->create();

        $this->actingAs($usuario)
            ->post(route('solicitudes-cambio.store'), [])
            ->assertSessionHasErrors([
                'proyecto_id',
                'titulo',
                'descripcion',
            ]);
    }

    public function test_se_validan_las_longitudes(): void
    {
        $usuario = Usuario::factory()->create();
        $solicitud = $this->crearSolicitud($usuario);

        $this->actingAs($usuario)
            ->put(route('solicitudes-cambio.update', $solicitud), [
                'titulo' => str_repeat('a', 151),
                'descripcion' => str_repeat('a', 5001),
            ])->assertSessionHasErrors(['titulo', 'descripcion']);
    }

    public function test_un_usuario_sin_sesion_no_accede(): void
    {
        $this->get(route('solicitudes-cambio.index'))
            ->assertRedirect();
    }

    public function test_el_listado_solo_muestra_solicitudes_propias(): void
    {
        $usuario = Usuario::factory()->create();
        $otroUsuario = Usuario::factory()->create();

        $propia = $this->crearSolicitud($usuario);
        $ajena = $this->crearSolicitud($otroUsuario);

        $this->withoutVite();

        $this->actingAs($usuario)
            ->get(route('solicitudes-cambio.index'))
            ->assertOk()
            ->assertViewHas('solicitudes', function ($solicitudes) use ($propia, $ajena) {
                return $solicitudes->contains('id', $propia->id)
                    && ! $solicitudes->contains('id', $ajena->id);
            });
    }
}
