<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login.login'); // Asegúrate que esté en resources/views/login/login.blade.php
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password', 'rol');

        // Buscar usuario por email y rol
        $user = DB::table('usuarios')
            ->where('email', $credentials['email'])
            ->where('rol', $credentials['rol'])
            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Usuario no encontrado.');
        }

        // Comparar contraseña sin hash (NO SEGURO para producción)
        if ($credentials['password'] !== $user->password_hash) {
            return redirect()->back()->with('error', 'Contraseña incorrecta.');
        }

        // Verificar estado del usuario (si está activo o no)
        if (isset($user->estado) && $user->estado == 0) {
            return redirect()->back()->with('error', 'Usuario inactivo.');
        }

        // Obtener el ID del médico o paciente asociado
        $medicoId = null;
        $pacienteId = null;

        if ($user->rol === 'medico') {
            $medico = DB::table('medicos')->where('usuario_id', $user->id)->first();
            $medicoId = $medico?->id;
        }

        if ($user->rol === 'paciente') {
            $paciente = DB::table('pacientes')->where('usuario_id', $user->id)->first();
            $pacienteId = $paciente?->id;
        }

        // Guardar en sesión
        Session::put('usuario', [
            'id' => $user->id,
            'nombre' => $user->nombre,
            'apellido' => $user->apellido,
            'email' => $user->email,
            'rol' => $user->rol,
            'medico_id' => $medicoId,
            'paciente_id' => $pacienteId,
        ]);

        // Redirigir al dashboard correspondiente
        return match ($user->rol) {
            'admin' => redirect('/admin/dashboard'),
            'medico' => redirect('/medico/dashboard'),
            'paciente' => redirect('/paciente/dashboard'),
            default => redirect('/login')->with('error', 'Rol no válido.'),
        };
    }

}
