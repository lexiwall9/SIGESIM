@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Panel de {{ ucfirst(session('rol')) }}</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white p-6 rounded shadow">
            <h3 class="font-semibold text-lg mb-2">Bienvenido a SIGECIM-PC</h3>
            <p class="text-sm text-gray-700">Aquí puedes gestionar toda la información según tu rol: citas, reportes, pacientes, etc.</p>
        </div>

        {{-- Puedes añadir más tarjetas personalizadas aquí --}}
    </div>
@endsection
