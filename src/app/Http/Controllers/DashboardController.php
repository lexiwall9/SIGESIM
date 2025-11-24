<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use App\Models\Medico;
use App\Models\Paciente;

class DashboardController extends Controller
{
    public function admin()
    {
        $usuario = Session::get('usuario');
        if (!$usuario || $usuario['rol'] !== 'admin') return redirect('/login');

        return view('admin.dashboard', compact('usuario'));
    }

    public function medico()
    {
        $usuario = Session::get('usuario');
        if (!$usuario || $usuario['rol'] !== 'medico') return redirect('/login');

        $medico = Medico::with('usuario')->where('usuario_id', $usuario['id'])->first();
        return view('medico.dashboard', compact('usuario', 'medico'));
    }

public function paciente()
{
    $usuario = Session::get('usuario');
    if (!$usuario || $usuario['rol'] !== 'paciente') return redirect('/login');

    $paciente = Paciente::with('usuario')->where('usuario_id', $usuario['id'])->first();
    return view('paciente.dashboard', compact('usuario', 'paciente'));
}
}
