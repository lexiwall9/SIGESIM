@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-6">
    <h2 class="text-2xl font-bold text-indigo-700 mb-4">✍️ Confirmar/Editar Cita</h2>

    <form action="{{ route('confirmaciones.update', $cita->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-1">Paciente:</label>
            <div>{{ $cita->paciente->usuario->nombre ?? '' }} {{ $cita->paciente->usuario->apellido ?? '' }}</div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-1">Fecha y hora:</label>
            <div>{{ $cita->fecha }} {{ $cita->hora }}</div>
        </div>

        <div class="mb-4">
            <label for="estado" class="block text-gray-700 font-semibold mb-1">Estado:</label>
            <select name="estado" id="estado" class="w-full border rounded px-3 py-2">
                <option value="confirmada" {{ $cita->estado == 'confirmada' ? 'selected' : '' }}>Confirmar</option>
                <option value="rechazada" {{ $cita->estado == 'rechazada' ? 'selected' : '' }}>Rechazar</option>
            </select>
        </div>

        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
            Guardar
        </button>
    </form>
</div>
@endsection
