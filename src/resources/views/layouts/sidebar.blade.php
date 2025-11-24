@php
    $usuario = session('usuario');
    $rol = $usuario['rol'] ?? 'paciente'; // valor por defecto si no existe
    $color = $rol === 'admin' ? 'indigo' : ($rol === 'medico' ? 'green' : 'blue');
@endphp

<aside class="w-64 bg-{{ $color }}-700 text-white p-4 min-h-screen">
    <div class="mb-6 text-center">
        <img src="{{ asset('assets/imagenes/login_usuario.png') }}" class="w-20 mx-auto rounded-full">
        <p class="mt-2 font-semibold capitalize">{{ $rol }}</p>
    </div>

    <nav class="space-y-2">
        <a href="{{ url('dashboard') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Inicio</a>

        @if($rol === 'admin')
            <a href="{{ url('admin/usuarios') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Gestión de Usuarios</a>
            <a href="{{ url('admin/medicos') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Gestión de Médicos</a>
            <a href="{{ url('admin/reportes') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Reportes Operativos</a>
            <a href="{{ url('admin/asignaciones') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Asignaciones Inteligentes</a>

        @elseif($rol === 'medico')
            <a href="{{ url('medico/citas') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Mis Citas Programadas</a>
            <a href="{{ url('medico/agenda') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Mi Agenda</a>
            <a href="{{ url('medico/seguimientos') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Seguimiento a Pacientes</a>
            <a href="{{ url('medico/confirmaciones') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Confirmar/Editar Citas</a>
            <a href="{{ url('medico/notificaciones') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Notificaciones</a>
            <a href="{{ url('medico/reportes') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Reportes Personales</a>

        @elseif($rol === 'paciente')
            <a href="{{ url('paciente/solicitar-cita') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Solicitar Cita</a>
            <a href="{{ url('paciente/citas-programadas') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Mis Citas Agendadas</a>
            <a href="{{ url('paciente/reprogramar-cita') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Reprogramar/Cancelar Cita</a>
            <a href="{{ url('paciente/sintomas') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Registrar Síntomas</a>
            <a href="{{ url('paciente/seguimiento') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Seguimiento Post-Atención</a>
            <a href="{{ url('paciente/notificaciones') }}" class="block hover:bg-{{ $color }}-800 px-3 py-2 rounded">Notificaciones</a>
        @endif

        <a href="{{ url('/logout') }}" class="block hover:bg-red-600 px-3 py-2 rounded mt-4">Cerrar Sesión</a>
    </nav>
</aside>
