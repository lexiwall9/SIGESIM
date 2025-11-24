@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4 text-indigo-700">✏️ Editar Seguimiento</h2>

    <form action="{{ route('seguimientos.update', $seguimiento->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <label class="block">
            <span class="text-gray-700">Notas</span>
            <textarea name="notas" class="w-full border rounded px-3 py-2" rows="5" required>{{ $seguimiento->notas }}</textarea>
        </label>

        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded">Actualizar</button>
    </form>
</div>
@endsection
