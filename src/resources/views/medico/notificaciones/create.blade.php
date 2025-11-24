@extends('layouts.app')

@section('content')
<div class="p-6 max-w-xl mx-auto">
    <h2 class="text-2xl font-bold text-indigo-700 mb-6">🆕 Nueva Notificación</h2>

    <form action="{{ route('notificaciones.store') }}" method="POST" class="space-y-4">
        @csrf

        <label class="block">
            <span class="text-gray-700">Paciente (Cita)</span>
            <select name="cita_id" class="w-full border px-3 py-2 rounded" required>
                @foreach($citas as $cita)
                    <option value="{{ $cita->id }}">
                        {{ $cita->paciente->usuario->nombre }} {{ $cita->paciente->usuario->apellido }} - {{ $cita->fecha }} {{ $cita->hora }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="block">
            <span class="text-gray-700">Tipo</span>
            <input type="text" name="tipo" class="w-full border px-3 py-2 rounded" placeholder="Ej: Reprogramación" required>
        </label>

        <label class="block">
            <span class="text-gray-700">Mensaje</span>
            <textarea name="mensaje" class="w-full border px-3 py-2 rounded" rows="4" required></textarea>
        </label>

        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">
            Enviar Notificación
        </button>
    </form>
</div>
@endsection
