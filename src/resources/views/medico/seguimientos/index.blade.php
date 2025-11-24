@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4 text-indigo-700">📋 Seguimiento a Pacientes</h2>

    <a href="{{ route('seguimientos.create') }}" class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">+ Nuevo Seguimiento</a>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full bg-white border border-gray-200 rounded shadow">
        <thead class="bg-indigo-700 text-white">
            <tr>
                <th class="px-4 py-2">Fecha</th>
                <th class="px-4 py-2">Paciente</th>
                <th class="px-4 py-2">Notas</th>
                <th class="px-4 py-2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($seguimientos as $s)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($s->fecha)->format('d/m/Y') }}</td>
                    <td class="px-4 py-2">{{ $s->paciente->usuario->nombre }} {{ $s->paciente->usuario->apellido }}</td>
                    <td class="px-4 py-2">{{ Str::limit($s->notas, 50) }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('seguimientos.edit', $s->id) }}" class="text-blue-600 hover:underline">Editar</a>
                        <form action="{{ route('seguimientos.destroy', $s->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('¿Eliminar seguimiento?')" class="text-red-600 hover:underline">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-4">No hay seguimientos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
