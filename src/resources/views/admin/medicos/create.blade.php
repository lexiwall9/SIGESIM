@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold text-green-700 mb-6">Registrar Nuevo Médico</h2>

    <form action="{{ route('medicos.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Especialidad --}}
            <div>
                <label for="especialidad" class="block text-sm font-semibold text-gray-700">Especialidad</label>
                <input type="text" name="especialidad" id="especialidad"
                    value="{{ old('especialidad', $medico->especialidad ?? '') }}"
                    placeholder="Ej: Cardiología, Pediatría, etc."
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500" required>
                @error('especialidad')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Número de Colegiatura --}}
            <div>
                <label for="numero_colegiatura" class="block text-sm font-semibold text-gray-700">N° Colegiatura</label>
                <input type="text" name="numero_colegiatura" id="numero_colegiatura"
                    value="{{ old('numero_colegiatura', $medico->numero_colegiatura ?? '') }}"
                    placeholder="Ej: 123456"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500" required>
                @error('numero_colegiatura')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Teléfono --}}
            <div>
                <label for="telefono" class="block text-sm font-semibold text-gray-700">Teléfono</label>
                <input type="text" name="telefono" id="telefono"
                    value="{{ old('telefono', $medico->telefono ?? '') }}"
                    placeholder="Ej: 987654321"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500" required>
                @error('telefono')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Horario de Atención --}}
            <div>
                <label for="horario_atencion" class="block text-sm font-semibold text-gray-700">Horario de Atención</label>
                <input type="text" name="horario_atencion" id="horario_atencion"
                    value="{{ old('horario_atencion', $medico->horario_atencion ?? '') }}"
                    placeholder="Ej: Lunes a Viernes de 8am a 1pm"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500" required>
                @error('horario_atencion')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Usuario Vinculado (solo rol médico) --}}
            <div class="md:col-span-2">
                <label for="usuario_id" class="block text-sm font-semibold text-gray-700">Usuario Vinculado</label>
                <select name="usuario_id" id="usuario_id"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500" required>
                    <option value="">-- Selecciona un usuario con rol médico --</option>
                    @foreach($usuarios as $usuario)
                        @if($usuario->rol === 'medico')
                        <option value="{{ $usuario->id }}"
                            {{ old('usuario_id', $medico->usuario_id ?? '') == $usuario->id ? 'selected' : '' }}>
                            {{ $usuario->nombre }} {{ $usuario->apellido }} - {{ $usuario->email }}
                        </option>
                        @endif
                    @endforeach
                </select>
                @error('usuario_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Botón de Guardar --}}
        <div class="mt-6 text-right">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow transition">
                Guardar Médico
            </button>
        </div>
    </form>
</div>
@endsection
