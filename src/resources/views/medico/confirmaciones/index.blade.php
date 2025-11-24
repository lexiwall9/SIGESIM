@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold text-indigo-700 mb-4">📋 Confirmación de Citas</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full bg-white border rounded shadow">
        <thead class="bg-indigo-700 text-white">
            <tr>
                <th class="px-4 py-2">Fecha</th>
                <th class="px-4 py-2">Hora</th>
                <th class="px-4 py-2">Paciente</th>
                <th class="px-4 py-2">Urgencia</th>
                <th class="px-4 py-2">Acción</th>
            </tr>
        </thead>
        <tbody>
            @forelse($citasPendientes as $cita)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $cita->fecha }}</td>
                    <td class="px-4 py-2">{{ $cita->hora }}</td>
                    <td class="px-4 py-2">{{ $cita->paciente->usuario->nombre ?? '' }} {{ $cita->paciente->usuario->apellido ?? '' }}</td>
                    <td class="px-4 py-2">{{ $cita->nivel_urgencia }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('confirmaciones.edit', $cita->id) }}"
                           class="text-blue-600 hover:underline">Editar</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4">No hay citas pendientes.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection