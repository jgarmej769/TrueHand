<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Mis proyectos
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 text-gray-900 dark:text-gray-100">

        @if(session('success'))
            <p class="mb-4 text-green-600 dark:text-green-400">
                {{ session('success') }}
            </p>
        @endif

        @if(session('error'))
            <p class="mb-4 text-red-600 dark:text-red-400">
                {{ session('error') }}
            </p>
        @endif

        <a href="{{ route('proyectos.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            Nuevo proyecto
        </a>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-gray-500">
                        <th class="p-3">Nombre</th>
                        <th class="p-3">Presupuesto</th>
                        <th class="p-3">Entrega prevista</th>
                        <th class="p-3">Desarrolladores</th>
                        <th class="p-3">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($proyectos as $proyecto)
                        <tr class="border-b border-gray-500">
                            <td class="p-3">
                                <a href="{{ route('proyectos.show', $proyecto) }}"
                                   class="text-blue-600 dark:text-blue-400">
                                    {{ $proyecto->nombre }}
                                </a>
                            </td>

                            <td class="p-3">
                                {{ number_format($proyecto->presupuesto_inicial, 2, ',', '.') }} €
                            </td>

                            <td class="p-3">
                                {{ $proyecto->fecha_entrega_prevista->format('d/m/Y') }}
                            </td>

                            <td class="p-3">
                                {{ $proyecto->desarrolladores_count }}
                            </td>

                            <td class="p-3">
                                <a href="{{ route('proyectos.edit', $proyecto) }}"
                                   class="text-blue-600 dark:text-blue-400">
                                    Editar
                                </a>

                                <form action="{{ route('proyectos.destroy', $proyecto) }}"
                                      method="POST" class="inline ml-3">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 dark:text-red-400"
                                            onclick="return confirm('¿Eliminar este proyecto?')">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center">
                                No tienes proyectos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $proyectos->links() }}
        </div>
    </div>
</x-app-layout>
