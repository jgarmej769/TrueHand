<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100">
            Detalle de solicitud
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto py-8 px-4 space-y-4 text-gray-100">
        <h3 class="text-lg font-bold">
            {{ $solicitudCambio->titulo }}
        </h3>

        <p>Proyecto: {{ $solicitudCambio->proyecto->nombre }}</p>

        <p>Solicitante: {{ $solicitudCambio->solicitante->name }}</p>

        <p>Estado: {{ $solicitudCambio->estado }}</p>

        <p>Descripción: {{ $solicitudCambio->descripcion }}</p>

        <a class="text-blue-400"
           href="{{ route('solicitudes-cambio.edit', $solicitudCambio) }}">
            Editar
        </a>

        <a class="text-blue-400 ml-3"
           href="{{ route('solicitudes-cambio.index') }}">
            Volver al listado
        </a>
    </div>
</x-app-layout>
