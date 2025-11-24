@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-3xl font-bold mb-6 text-indigo-700">Gestión de Usuarios</h2>

    <a href="{{ route('usuarios.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded shadow-md transition">
        + Nuevo Usuario
    </a>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mt-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto mt-6">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow">
            <thead class="bg-indigo-700 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">ID</th>
                    <th class="px-4 py-2 text-left">Nombre</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Rol</th>
                    <th class="px-4 py-2 text-left">Estado</th>
                    <th class="px-4 py-2 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $usuario)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $usuario->id }}</td>
                    <td class="px-4 py-2">{{ $usuario->nombre }} {{ $usuario->apellido }}</td>
                    <td class="px-4 py-2">{{ $usuario->email }}</td>
                    <td class="px-4 py-2 capitalize">{{ $usuario->rol }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 text-sm rounded-full 
                            {{ $usuario->estado ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                            {{ $usuario->estado ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td class="px-4 py-2 flex gap-2">
                        <a href="{{ route('usuarios.edit', $usuario->id) }}" 
                           class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded shadow transition">
                            Editar
                        </a>
                        <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este usuario?')">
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
@endsection
