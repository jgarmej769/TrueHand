<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\SolicitudCambio;
use Illuminate\Http\Request;

class SolicitudCambioController extends Controller
{
    public function index()
    {
        $solicitudes = SolicitudCambio::with(['proyecto', 'solicitante'])
            ->where('solicitante_id', auth()->id())
            ->paginate(10);

        return view('solicitudes-cambio.index', compact('solicitudes'));
    }

    public function create()
    {
        $proyectos = Proyecto::where('cliente_id', auth()->id())
            ->get();

        return view('solicitudes-cambio.create', compact('proyectos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'proyecto_id' => ['required', 'integer', 'exists:proyectos,id'],
            'titulo' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string', 'max:5000'],
        ]);

        Proyecto::where('cliente_id', auth()->id())
            ->findOrFail($datos['proyecto_id']);

        $datos['solicitante_id'] = auth()->id();
        $datos['estado'] = 'pendiente';

        SolicitudCambio::create($datos);

        return redirect()
            ->route('solicitudes-cambio.index')
            ->with('success', 'Solicitud creada correctamente.');
    }

    public function show(SolicitudCambio $solicitudCambio)
    {
        abort_unless(
            $solicitudCambio->solicitante_id == auth()->id(),
            403
        );

        $solicitudCambio->load(['proyecto', 'solicitante']);

        return view('solicitudes-cambio.show', compact('solicitudCambio'));
    }

    public function edit(SolicitudCambio $solicitudCambio)
    {
        abort_unless(
            $solicitudCambio->solicitante_id == auth()->id(),
            403
        );

        return view('solicitudes-cambio.edit', compact('solicitudCambio'));
    }

    public function update(Request $request, SolicitudCambio $solicitudCambio)
    {
        abort_unless(
            $solicitudCambio->solicitante_id == auth()->id(),
            403
        );

        $datos = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string', 'max:5000'],
        ]);

        $solicitudCambio->update($datos);

        return redirect()
            ->route('solicitudes-cambio.index')
            ->with('success', 'Solicitud actualizada correctamente.');
    }

    public function destroy(SolicitudCambio $solicitudCambio)
    {
        abort_unless(
            $solicitudCambio->solicitante_id == auth()->id(),
            403
        );

        $solicitudCambio->delete();

        return redirect()
            ->route('solicitudes-cambio.index')
            ->with('success', 'Solicitud eliminada correctamente.');
    }
}
