<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cita;

class ConfirmacionController extends Controller
{
    public function index()
    {
        $medicoId = session('usuario.medico_id');

        $citasPendientes = Cita::with('paciente.usuario')
            ->where('medico_id', $medicoId)
            ->where('estado', 'pendiente')
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();

        return view('medico.confirmaciones.index', compact('citasPendientes'));
    }

    public function edit($id)
    {
        $cita = Cita::with('paciente.usuario')->findOrFail($id);
        return view('medico.confirmaciones.edit', compact('cita'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:confirmada,rechazada',
        ]);

        $cita = Cita::findOrFail($id);
        $cita->estado = $request->estado;
        $cita->fecha_confirmacion = now();
        $cita->save();

        return redirect()->route('confirmaciones.index')->with('success', 'Cita actualizada correctamente.');
    }
}
