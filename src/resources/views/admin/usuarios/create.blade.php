@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold text-indigo-700 mb-6">Registrar Nuevo Usuario</h2>

    <form action="{{ route('usuarios.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" required class="w-full border-gray-300 rounded-lg shadow-sm" />
                @error('nombre') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold">Apellido</label>
                <input type="text" name="apellido" value="{{ old('apellido') }}" required class="w-full border-gray-300 rounded-lg shadow-sm" />
                @error('apellido') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border-gray-300 rounded-lg shadow-sm" />
                @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold">Contraseña</label>
                <input type="text" name="password_hash" required class="w-full border-gray-300 rounded-lg shadow-sm" />
                @error('password_hash') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold">Rol</label>
                <select name="rol" required class="w-full border-gray-300 rounded-lg shadow-sm">
                    <option value="">-- Selecciona un rol --</option>
                    <option value="admin" {{ old('rol') == 'admin' ? 'selected' : '' }}>Administrador</option>
                    <option value="medico" {{ old('rol') == 'medico' ? 'selected' : '' }}>Médico</option>
                    <option value="paciente" {{ old('rol') == 'paciente' ? 'selected' : '' }}>Paciente</option>
                </select>
                @error('rol') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold">Fecha de Registro</label>
                <input type="date" name="fecha_registro" value="{{ old('fecha_registro') }}" required class="w-full border-gray-300 rounded-lg shadow-sm" />
                @error('fecha_registro') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
                        <div class="mt-4">
                <label for="estado" class="block text-sm font-semibold text-gray-700">Estado</label>
                <select name="estado" id="estado" class="w-full border-gray-300 rounded-lg shadow-sm">
                    <option value="1" {{ old('estado', $usuario->estado ?? 1) == 1 ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ old('estado', $usuario->estado ?? 1) == 0 ? 'selected' : '' }}>Inactivo</option>
                </select>
                @error('estado')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 text-right">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded shadow">Guardar Usuario</button>
        </div>
    </form>
</div>
@endsection
