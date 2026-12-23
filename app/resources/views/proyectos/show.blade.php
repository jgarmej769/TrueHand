<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            {{ $proyecto->nombre }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8 px-4 space-y-4 text-gray-900 dark:text-gray-100">

        <p>
            <strong>Cliente:</strong>
            {{ $proyecto->cliente->name }}
        </p>

        <p>
            <strong>Descripción:</strong>
            {{ $proyecto->descripcion }}
        </p>

        <p>
            <strong>Presupuesto inicial:</strong>
            {{ number_format($proyecto->presupuesto_inicial, 2, ',', '.') }} €
        </p>

        <p>
            <strong>Fecha de entrega prevista:</strong>
            {{ $proyecto->fecha_entrega_prevista->format('d/m/Y') }}
        </p>

        <hr>

        <h3 class="font-semibold text-lg">
            Desarrolladores asignados
            ({{ $proyecto->desarrolladores->count() }})
        </h3>

        <ul class="list-disc ml-6">
            @forelse($proyecto->desarrolladores as $desarrollador)
                <li>{{ $desarrollador->name }}</li>
            @empty
                <li>No hay desarrolladores asignados.</li>
            @endforelse
        </ul>

        <div class="pt-4">
            <a href="{{ route('proyectos.edit', $proyecto) }}"
               class="bg-blue-600 text-white px-4 py-2 rounded">
                Editar proyecto
            </a>

            <a href="{{ route('proyectos.index') }}" class="ml-3">
                Volver al listado
            </a>
        </div>
    </div>
</x-app-layout>
