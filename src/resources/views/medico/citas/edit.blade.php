@extends('layouts.app')

@section('content')
<div class="p-6 max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold text-indigo-700 mb-4">Editar Cita Médica</h2>

    <form action="{{ route('citas.update', $cita->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Paciente --}}
            <div>
                <label for="paciente_id" class="block text-sm font-semibold text-gray-700">Paciente</label>
                <select name="paciente_id" id="paciente_id" class="w-full rounded border-gray-300 shadow-sm" required>
                    <option value="">-- Selecciona un paciente --</option>
                    @foreach($pacientes as $paciente)
                        <option value="{{ $paciente->id }}"
                            {{ old('paciente_id', $cita->paciente_id) == $paciente->id ? 'selected' : '' }}>
                            {{ $paciente->usuario->nombre }} {{ $paciente->usuario->apellido }}
                        </option>
                    @endforeach
                </select>
                @error('paciente_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- Fecha --}}
            <div>
                <label for="fecha" class="block text-sm font-semibold text-gray-700">Fecha</label>
                <input type="date" name="fecha" id="fecha"
                    value="{{ old('fecha', $cita->fecha) }}"
                    class="w-full rounded border-gray-300 shadow-sm" required>
                @error('fecha') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- Hora --}}
            <div>
                <label for="hora" class="block text-sm font-semibold text-gray-700">Hora</label>
                <input type="time" name="hora" id="hora"
                    value="{{ old('hora', $cita->hora) }}"
                    class="w-full rounded border-gray-300 shadow-sm" required>
                @error('hora') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- Especialidad --}}
            <div>
                <label for="especialidad" class="block text-sm font-semibold text-gray-700">Especialidad</label>
                <input type="text" name="especialidad" id="especialidad"
                    value="{{ old('especialidad', $cita->especialidad) }}"
                    class="w-full rounded border-gray-300 shadow-sm" required>
                @error('especialidad') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- Nivel de urgencia --}}
            <div>
                <label for="nivel_urgencia" class="block text-sm font-semibold text-gray-700">Nivel de Urgencia</label>
                <select name="nivel_urgencia" id="nivel_urgencia" class="w-full rounded border-gray-300 shadow-sm" required>
                    <option value="">-- Selecciona --</option>
                    <option value="baja" {{ old('nivel_urgencia', $cita->nivel_urgencia) == 'baja' ? 'selected' : '' }}>Baja</option>
                    <option value="media" {{ old('nivel_urgencia', $cita->nivel_urgencia) == 'media' ? 'selected' : '' }}>Media</option>
                    <option value="alta" {{ old('nivel_urgencia', $cita->nivel_urgencia) == 'alta' ? 'selected' : '' }}>Alta</option>
                </select>
                @error('nivel_urgencia') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- Estado --}}
            <div>
                <label for="estado" class="block text-sm font-semibold text-gray-700">Estado</label>
                <select name="estado" id="estado" class="w-full rounded border-gray-300 shadow-sm" required>
                    <option value="pendiente" {{ old('estado', $cita->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="confirmada" {{ old('estado', $cita->estado) == 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                    <option value="cancelada" {{ old('estado', $cita->estado) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                </select>
                @error('estado') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- Síntomas --}}
            <div class="md:col-span-2">
                <label for="sintomas" class="block text-sm font-semibold text-gray-700">Síntomas</label>
                <textarea name="sintomas" id="sintomas" rows="3"
                    class="w-full rounded border-gray-300 shadow-sm">{{ old('sintomas', $cita->sintomas) }}</textarea>
                @error('sintomas') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-6">
            <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded shadow-md transition">
                Actualizar Cita
            </button>
        </div>
    </form>
</div>
@endsection
