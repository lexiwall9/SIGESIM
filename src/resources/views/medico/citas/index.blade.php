@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-3xl font-bold mb-6 text-indigo-700">🗓️ Mis Citas Programadas (Próximos 5 días)</h2>

    <a href="{{ route('citas.create') }}"
       class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded shadow-md transition inline-block mb-4">
        + Nueva Cita
    </a>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @forelse($citas as $fecha => $citasDelDia)
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">
                📅 {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}
            </h3>

            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-300 rounded shadow">
                    <thead class="bg-indigo-700 text-white">
                        <tr>
                            <th class="px-4 py-2 text-left">Hora</th>
                            <th class="px-4 py-2 text-left">Paciente</th>
                            <th class="px-4 py-2 text-left">Especialidad</th>
                            <th class="px-4 py-2 text-left">Urgencia</th>
                            <th class="px-4 py-2 text-left">Estado</th>
                            <th class="px-4 py-2 text-left">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($citasDelDia as $cita)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $cita->hora }}</td>
                                <td class="px-4 py-2">
                                    {{ $cita->paciente->usuario->nombre ?? '-' }}
                                    {{ $cita->paciente->usuario->apellido ?? '' }}
                                </td>
                                <td class="px-4 py-2">{{ $cita->especialidad }}</td>
                                <td class="px-4 py-2">{{ $cita->nivel_urgencia }}</td>
                                <td class="px-4 py-2 capitalize">
                                    <span class="px-2 py-1 text-sm rounded-full 
                                        {{ $cita->estado === 'confirmada' ? 'bg-green-200 text-green-800' : 'bg-yellow-200 text-yellow-800' }}">
                                        {{ ucfirst($cita->estado) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 flex gap-2">
                                    <a href="{{ route('citas.edit', $cita->id) }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded shadow transition">
                                        Editar
                                    </a>
                                    <form action="{{ route('citas.destroy', $cita->id) }}" method="POST"
                                          onsubmit="return confirm('¿Eliminar esta cita?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded shadow transition">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <p class="text-gray-600 mt-4">No tienes citas programadas en los próximos 5 días.</p>
    @endforelse
</div>
@endsection
