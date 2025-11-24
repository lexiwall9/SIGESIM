@extends('layouts.app')

@section('content')
<div class="p-6 max-w-3xl mx-auto">
    <h2 class="text-2xl font-bold text-indigo-700 mb-4">Registrar Nueva Cita</h2>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('citas.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="paciente_id" class="block font-medium text-sm text-gray-700">Paciente</label>
                <select name="paciente_id" id="paciente_id" class="w-full border-gray-300 rounded-lg shadow-sm" required>
                    <option value="">-- Seleccione --</option>
                    @foreach($pacientes as $paciente)
                        <option value="{{ $paciente->id }}">{{ $paciente->usuario->nombre }} {{ $paciente->usuario->apellido }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="fecha" class="block font-medium text-sm text-gray-700">Fecha</label>
                <input type="date" name="fecha" class="w-full border-gray-300 rounded-lg shadow-sm" required>
            </div>

            <div>
                <label for="hora" class="block font-medium text-sm text-gray-700">Hora</label>
                <input type="time" name="hora" class="w-full border-gray-300 rounded-lg shadow-sm" required>
            </div>

            <div>
                <label for="especialidad" class="block font-medium text-sm text-gray-700">Especialidad</label>
                <input type="text" name="especialidad" class="w-full border-gray-300 rounded-lg shadow-sm" required>
            </div>

            <div>
                <label for="nivel_urgencia" class="block font-medium text-sm text-gray-700">Nivel de Urgencia</label>
                <select name="nivel_urgencia" class="w-full border-gray-300 rounded-lg shadow-sm" required>
                    <option value="baja">Baja</option>
                    <option value="media">Media</option>
                    <option value="alta">Alta</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="sintomas" class="block font-medium text-sm text-gray-700">Síntomas</label>
                <textarea name="sintomas" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm" required></textarea>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded shadow">
                Registrar Cita
            </button>
        </div>
    </form>
</div>
@endsection
