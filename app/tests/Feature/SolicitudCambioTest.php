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
}
