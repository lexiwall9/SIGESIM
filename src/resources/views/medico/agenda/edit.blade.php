@extends('layouts.app')

@section('content')
<div class="p-6 max-w-xl mx-auto">
    <h2 class="text-2xl font-bold mb-4 text-indigo-700">✏️ Editar Bloque de Agenda</h2>

    <form action="{{ route('agenda.update', $agenda->id) }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="fecha" class="block font-semibold">Fecha</label>
            <input type="date" name="fecha" id="fecha" value="{{ $agenda->fecha }}" class="w-full mt-1 border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="hora_inicio" class="block font-semibold">Hora de Inicio</label>
            <input type="time" name="hora_inicio" id="hora_inicio" value="{{ $agenda->hora_inicio }}" class="w-full mt-1 border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="hora_fin" class="block font-semibold">Hora de Fin</label>
            <input type="time" name="hora_fin" id="hora_fin" value="{{ $agenda->hora_fin }}" class="w-full mt-1 border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">¿Disponible?</label>
            <select name="disponible" class="w-full mt-1 border rounded px-3 py-2">
                <option value="1" @if($agenda->disponible) selected @endif>Sí</option>
                <option value="0" @if(!$agenda->disponible) selected @endif>No</option>
            </select>
        </div>

        <div class="flex justify-between items-center">
            <a href="{{ route('agenda.index') }}" class="text-sm text-gray-600 hover:underline">← Volver</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                Actualizar Agenda
            </button>
        </div>
    </form>
</div>
@endsection
