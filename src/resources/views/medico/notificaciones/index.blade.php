@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4 text-indigo-700">📨 Notificaciones Enviadas</h2>

    <a href="{{ route('notificaciones.create') }}"
       class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded shadow inline-block mb-4">
        + Nueva Notificación
    </a>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full bg-white border border-gray-200 rounded shadow">
        <thead class="bg-indigo-700 text-white">
            <tr>
                <th class="px-4 py-2">Fecha</th>
                <th class="px-4 py-2">Paciente</th>
                <th class="px-4 py-2">Tipo</th>
                <th class="px-4 py-2">Mensaje</th>
                <th class="px-4 py-2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($notificaciones as $notificacion)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($notificacion->fecha_envio)->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-2">
                        {{ $notificacion->cita->paciente->usuario->nombre ?? '-' }}
                        {{ $notificacion->cita->paciente->usuario->apellido ?? '' }}
                    </td>
                    <td class="px-4 py-2">{{ $notificacion->tipo }}</td>
                    <td class="px-4 py-2">{{ $notificacion->mensaje }}</td>
                    <td class="px-4 py-2">
                        <form action="{{ route('notificaciones.destroy', $notificacion->id) }}" method="POST" onsubmit="return confirm('¿Eliminar notificación?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-4">No se han enviado notificaciones.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
