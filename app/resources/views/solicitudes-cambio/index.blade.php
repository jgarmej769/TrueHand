<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100">
            Solicitudes de cambio
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto py-8 px-4 text-gray-100">
        @if (session('success'))
            <p class="mb-4 text-green-400">
                {{ session('success') }}
            </p>
        @endif

        <a href="{{ route('solicitudes-cambio.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            Nueva solicitud
        </a>

        <div class="mt-6 space-y-4">
            @forelse ($solicitudes as $solicitud)
                <div class="border border-gray-500 rounded p-4">
                    <h3 class="font-bold text-lg">
                        {{ $solicitud->titulo }}
                    </h3>

                    <p>Proyecto: {{ $solicitud->proyecto->nombre }}</p>
                    <p>Estado: {{ $solicitud->estado }}</p>

                    <div class="mt-2">
                        <a class="text-blue-400"
                           href="{{ route('solicitudes-cambio.show', $solicitud) }}">
                            Ver detalle
                        </a>

                        <a class="text-blue-400 ml-3"
                           href="{{ route('solicitudes-cambio.edit', $solicitud) }}">
                            Editar
                        </a>
                    </div>

                    <form method="POST"
                          action="{{ route('solicitudes-cambio.destroy', $solicitud) }}"
                          onsubmit="return confirm('¿Eliminar esta solicitud?')">
                        @csrf
                        @method('DELETE')

                        <button class="text-red-400 mt-2">
                            Eliminar
                        </button>
                    </form>
                </div>
            @empty
                <p>No tienes solicitudes de cambio.</p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $solicitudes->links() }}
        </div>
    </div>
</x-app-layout>
