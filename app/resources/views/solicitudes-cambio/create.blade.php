<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100">
            Nueva solicitud de cambio
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto py-8 px-4 text-gray-100">
        @if ($errors->any())
            <ul class="text-red-400 mb-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST"
              action="{{ route('solicitudes-cambio.store') }}"
              class="space-y-4">
            @csrf

            <div>
                <label for="proyecto_id">Proyecto</label>

                <select id="proyecto_id" name="proyecto_id"
                        class="block w-full rounded text-gray-900"
                        required>
                    <option value="">Selecciona un proyecto</option>

                    @foreach ($proyectos as $proyecto)
                        <option value="{{ $proyecto->id }}"
                            @selected(old('proyecto_id') == $proyecto->id)>
                            {{ $proyecto->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="titulo">Título</label>

                <input id="titulo" name="titulo"
                       value="{{ old('titulo') }}"
                       class="block w-full rounded text-gray-900"
                       maxlength="150" required>
            </div>

            <div>
                <label for="descripcion">Descripción</label>

                <textarea id="descripcion" name="descripcion"
                          class="block w-full rounded text-gray-900"
                          rows="5" maxlength="5000"
                          required>{{ old('descripcion') }}</textarea>
            </div>

            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Guardar
            </button>

            <a class="text-blue-400 ml-3"
               href="{{ route('solicitudes-cambio.index') }}">
                Volver
            </a>
        </form>
    </div>
</x-app-layout>
