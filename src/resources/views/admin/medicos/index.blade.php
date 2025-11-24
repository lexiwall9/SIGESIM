@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-3xl font-bold mb-6 text-green-700">Gestión de Médicos</h2>

    <a href="{{ route('medicos.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded shadow-md transition">
        + Nuevo Médico
    </a>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mt-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto mt-6">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow">
            <thead class="bg-green-700 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">ID</th>
                    <th class="px-4 py-2 text-left">Nombre</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Especialidad</th>
                    <th class="px-4 py-2 text-left">N° Colegiatura</th>
                    <th class="px-4 py-2 text-left">Teléfono</th>
                    <th class="px-4 py-2 text-left">Horario</th>
                    <th class="px-4 py-2 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($medicos as $medico)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $medico->id }}</td>
                    <td class="px-4 py-2">
                        {{ $medico->usuario->nombre ?? '' }} {{ $medico->usuario->apellido ?? '' }}
                    </td>
                    <td class="px-4 py-2">{{ $medico->usuario->email ?? '' }}</td>
                    <td class="px-4 py-2">{{ $medico->especialidad }}</td>
                    <td class="px-4 py-2">{{ $medico->numero_colegiatura }}</td>
                    <td class="px-4 py-2">{{ $medico->telefono }}</td>
                    <td class="px-4 py-2">{{ $medico->horario_atencion }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('medicos.edit', $medico->id) }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded mr-2">
                            Editar
                        </a>
                        <form action="{{ route('medicos.destroy', $medico->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Eliminar este médico?')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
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
@endsection