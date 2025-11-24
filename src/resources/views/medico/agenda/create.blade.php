@extends('layouts.app')

@section('content')
<div class="p-6 max-w-xl mx-auto">
    <h2 class="text-2xl font-bold mb-4 text-indigo-700">+ Agendar nuevo bloque</h2>

    <form action="{{ route('agenda.store') }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf

        <div class="mb-4">
            <label for="fecha" class="block font-semibold">Fecha</label>
            <input type="date" name="fecha" id="fecha" class="w-full mt-1 border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="hora_inicio" class="block font-semibold">Hora de Inicio</label>
            <input type="time" name="hora_inicio" id="hora_inicio" class="w-full mt-1 border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="hora_fin" class="block font-semibold">Hora de Fin</label>
            <input type="time" name="hora_fin" id="hora_fin" class="w-full mt-1 border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">¿Disponible?</label>
            <select name="disponible" class="w-full mt-1 border rounded px-3 py-2">
                <option value="1">Sí</option>
                <option value="0">No</option>
            </select>
        </div>

        <div class="flex justify-between items-center">
            <a href="{{ route('agenda.index') }}" class="text-sm text-gray-600 hover:underline">← Volver</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded shadow">
                Guardar Agenda
            </button>
        </div>
    </form>
</div>
@endsection
