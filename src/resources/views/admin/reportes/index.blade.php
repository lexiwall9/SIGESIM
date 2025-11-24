@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-3xl font-bold mb-6 text-indigo-700">Reportes Operativos</h2>

    {{-- Citas por especialidad --}}
    <div class="mb-8">
        <h3 class="text-xl font-semibold mb-3 text-indigo-600">Citas por Especialidad</h3>
        <table class="min-w-full bg-white shadow rounded border">
            <thead class="bg-indigo-700 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">Especialidad</th>
                    <th class="px-4 py-2 text-left">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($citasPorEspecialidad as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $item->especialidad }}</td>
                    <td class="px-4 py-2">{{ $item->total }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Citas por médico --}}
    <div class="mb-8">
        <h3 class="text-xl font-semibold mb-3 text-green-600">Citas por Médico</h3>
        <table class="min-w-full bg-white shadow rounded border">
            <thead class="bg-green-700 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">Médico</th>
                    <th class="px-4 py-2 text-left">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($citasPorMedico as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $item->medico->usuario->nombre ?? 'Desconocido' }} {{ $item->medico->usuario->apellido ?? '' }}</td>
                    <td class="px-4 py-2">{{ $item->total }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Citas por urgencia --}}
    <div class="mb-8">
        <h3 class="text-xl font-semibold mb-3 text-red-600">Citas por Nivel de Urgencia</h3>
        <table class="min-w-full bg-white shadow rounded border">
            <thead class="bg-red-700 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">Nivel de Urgencia</th>
                    <th class="px-4 py-2 text-left">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($citasPorUrgencia as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2 capitalize">{{ $item->nivel_urgencia }}</td>
                    <td class="px-4 py-2">{{ $item->total }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
