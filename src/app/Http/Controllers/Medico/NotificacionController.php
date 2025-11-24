<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notificacion;
use App\Models\Cita;
use Illuminate\Support\Carbon;

class NotificacionController extends Controller
{
    public function index()
    {
        $usuarioId = session('usuario.id');

        $notificaciones = Notificacion::with('cita.paciente.usuario')
            ->where('usuario_id', $usuarioId)
            ->orderByDesc('fecha_envio')
            ->get();

        return view('medico.notificaciones.index', compact('notificaciones'));
    }

    public function create()
    {
        $citas = Cita::with('paciente.usuario')
            ->where('medico_id', session('usuario.medico_id'))
            ->get();

        return view('medico.notificaciones.create', compact('citas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cita_id' => 'required|exists:citas,id',
            'tipo' => 'required|string|max:255',
            'mensaje' => 'required|string',
        ]);

        Notificacion::create([
            'usuario_id' => session('usuario.id'),
            'cita_id' => $request->cita_id,
            'tipo' => $request->tipo,
            'mensaje' => $request->mensaje,
            'leido' => false,
            'fecha_envio' => now(),
        ]);

        return redirect()->route('notificaciones.index')->with('success', 'Notificación enviada.');
    }

    public function destroy($id)
    {
        $notificacion = Notificacion::findOrFail($id);
        $notificacion->delete();

        return redirect()->route('notificaciones.index')->with('success', 'Notificación eliminada.');
    }
}
