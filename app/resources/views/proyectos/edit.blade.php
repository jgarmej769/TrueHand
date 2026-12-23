<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Editar proyecto
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto py-8 px-4 text-gray-900 dark:text-gray-100">

        @if($errors->any())
            <ul class="mb-4 text-red-600 dark:text-red-400">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('proyectos.update', $proyecto) }}"
              method="POST" class="space-y-4">

            @csrf
            @method('PUT')

            <div>
                <x-input-label for="nombre" value="Nombre del proyecto" />
                <x-text-input id="nombre" name="nombre" type="text"
                              class="block mt-1 w-full"
                              :value="old('nombre', $proyecto->nombre)"
                              maxlength="150" required />
            </div>

            <div>
                <x-input-label for="descripcion" value="Descripción" />
                <textarea id="descripcion" name="descripcion" rows="5"
                          class="block mt-1 w-full rounded-md border-gray-300 dark:bg-gray-900"
                          required>{{ old('descripcion', $proyecto->descripcion) }}</textarea>
            </div>

            <div>
                <x-input-label for="presupuesto_inicial" value="Presupuesto inicial (€)" />
                <x-text-input id="presupuesto_inicial"
                              name="presupuesto_inicial" type="number"
                              class="block mt-1 w-full"
                              :value="old('presupuesto_inicial', $proyecto->presupuesto_inicial)"
                              min="0" max="9999999999.99" step="0.01" required />
            </div>

            <div>
                <x-input-label for="fecha_entrega_prevista" value="Fecha de entrega prevista" />
                <x-text-input id="fecha_entrega_prevista"
                              name="fecha_entrega_prevista" type="date"
                              class="block mt-1 w-full"
                              :value="old('fecha_entrega_prevista', $proyecto->fecha_entrega_prevista->format('Y-m-d'))"
                              required />
            </div>

            <x-primary-button>
                Guardar cambios
            </x-primary-button>

            <a href="{{ route('proyectos.index') }}" class="ml-3">
                Cancelar
            </a>
        </form>
    </div>
</x-app-layout>
