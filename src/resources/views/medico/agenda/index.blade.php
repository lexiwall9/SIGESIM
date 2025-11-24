@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold text-indigo-700 mb-4">📅 Mi Agenda</h2>

    <a href="{{ route('agenda.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded shadow">
        + Agendar nuevo bloque
    </a>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 mt-4 p-3 rounded border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto mt-6">
        <table class="min-w-full bg-white border rounded shadow text-sm">
            <thead class="bg-indigo-700 text-white">
                <tr>
                    <th class="px-4 py-2">Fecha</th>
                    <th class="px-4 py-2">Inicio</th>
                    <th class="px-4 py-2">Fin</th>
                    <th class="px-4 py-2">Disponible</th>
                    <th class="px-4 py-2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agendas as $agenda)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($agenda->fecha)->format('d/m/Y') }}</td>
                        <td class="px-4 py-2">{{ $agenda->hora_inicio }}</td>
                        <td class="px-4 py-2">{{ $agenda->hora_fin }}</td>
                        <td class="px-4 py-2">
                            <span class="text-xs px-2 py-1 rounded-full 
                                {{ $agenda->disponible ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                {{ $agenda->disponible ? 'Sí' : 'No' }}
                            </span>
                        </td>
                        <td class="px-4 py-2 flex gap-2">
                            <a href="{{ route('agenda.edit', $agenda->id) }}" class="bg-blue-500 text-white px-3 py-1 rounded">Editar</a>
                            <form action="{{ route('agenda.destroy', $agenda->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este bloque?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-600 text-white px-3 py-1 rounded">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">No tienes horarios registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
