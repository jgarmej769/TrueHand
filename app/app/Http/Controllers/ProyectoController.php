<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProyectoController extends Controller
{
    // Listar los proyectos del usuario autenticado
    public function index(): View
    {
        $proyectos = Proyecto::withCount('desarrolladores')
            ->where('cliente_id', auth()->id())
            ->orderBy('nombre')
            ->paginate(10);

        return view('proyectos.index', compact('proyectos'));
    }

    // Mostrar el formulario de creación
    public function create(): View
    {
        return view('proyectos.create');
    }

    // Crear un proyecto
    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarProyecto($request);
        $datos['cliente_id'] = auth()->id();

        Proyecto::create($datos);

        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto creado correctamente.');
    }

    // Mostrar un proyecto y sus relaciones
    public function show(Proyecto $proyecto): View
    {
        $this->comprobarPropietario($proyecto);

        $proyecto->load(['cliente', 'desarrolladores']);

        return view('proyectos.show', compact('proyecto'));
    }

    // Mostrar el formulario de edición
    public function edit(Proyecto $proyecto): View
    {
        $this->comprobarPropietario($proyecto);

        return view('proyectos.edit', compact('proyecto'));
    }

    // Actualizar un proyecto
    public function update(Request $request, Proyecto $proyecto): RedirectResponse
    {
        $this->comprobarPropietario($proyecto);

        $proyecto->update($this->validarProyecto($request));

        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto actualizado correctamente.');
    }

    // Eliminar un proyecto
    public function destroy(Proyecto $proyecto): RedirectResponse
    {
        $this->comprobarPropietario($proyecto);

        if ($proyecto->desarrolladores()->exists()) {
            return redirect()->route('proyectos.index')
                ->with('error', 'No se puede eliminar un proyecto con desarrolladores asignados.');
        }

        if ($proyecto->solicitudesCambio()->exists()) {
            return redirect()->route('proyectos.index')
                ->with('error', 'No se puede eliminar un proyecto con solicitudes de cambio.');
        }

        $proyecto->delete();

        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto eliminado correctamente.');
    }

    // Validar los datos del formulario
    private function validarProyecto(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string'],
            'presupuesto_inicial' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:9999999999.99'
            ],
            'fecha_entrega_prevista' => ['required', 'date_format:Y-m-d'],
        ]);
    }

    // Comprobar la propiedad del proyecto
    private function comprobarPropietario(Proyecto $proyecto): void
    {
        abort_unless($proyecto->cliente_id == auth()->id(), 403);
    }
}
