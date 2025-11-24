@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4 text-indigo-700">➕ Nuevo Seguimiento</h2>

    <form action="{{ route('seguimientos.store') }}" method="POST" class="space-y-4">
        @csrf
        <label class="block">
            <span class="text-gray-700">Cita</span>
            <select name="cita_id" class="w-full border rounded px-3 py-2">
                @foreach($citas as $cita)
                    <option value="{{ $cita->id }}">
                        {{ $cita->fecha }} - {{ $cita->paciente->usuario->nombre }} {{ $cita->paciente->usuario->apellido }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="block">
            <span class="text-gray-700">Notas</span>
            <textarea name="notas" class="w-full border rounded px-3 py-2" rows="5" required></textarea>
        </label>

        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded">Guardar Seguimiento</button>
    </form>
</div>
@endsection
