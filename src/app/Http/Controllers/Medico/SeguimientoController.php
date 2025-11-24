<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seguimiento;
use App\Models\Paciente;
use App\Models\Cita;

class SeguimientoController extends Controller
{
    public function index()
    {
        $medicoId = session('usuario.medico_id');

        // Citas del médico con seguimiento
        $seguimientos = Seguimiento::with('paciente.usuario', 'cita')
            ->whereHas('cita', function ($query) use ($medicoId) {
                $query->where('medico_id', $medicoId);
            })
            ->orderByDesc('fecha')
            ->get();

        return view('medico.seguimientos.index', compact('seguimientos'));
    }

    public function create()
    {
        $medicoId = session('usuario.medico_id');

        // Obtener citas del médico con pacientes relacionados
        $citas = Cita::with('paciente.usuario')
            ->where('medico_id', $medicoId)
            ->orderByDesc('fecha')
            ->get();

        return view('medico.seguimientos.create', compact('citas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cita_id' => 'required|exists:citas,id',
            'notas' => 'required|string',
        ]);

        $cita = Cita::findOrFail($request->cita_id);

        Seguimiento::create([
            'cita_id' => $cita->id,
            'paciente_id' => $cita->paciente_id,
            'notas' => $request->notas,
            'fecha' => now(),
        ]);

        return redirect()->route('seguimientos.index')->with('success', 'Seguimiento registrado correctamente.');
    }

    public function edit($id)
    {
        $seguimiento = Seguimiento::findOrFail($id);

        return view('medico.seguimientos.edit', compact('seguimiento'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'notas' => 'required|string',
        ]);

        $seguimiento = Seguimiento::findOrFail($id);
        $seguimiento->update([
            'notas' => $request->notas,
        ]);

        return redirect()->route('seguimientos.index')->with('success', 'Seguimiento actualizado correctamente.');
    }

    public function destroy($id)
    {
        $seguimiento = Seguimiento::findOrFail($id);
        $seguimiento->delete();

        return redirect()->route('seguimientos.index')->with('success', 'Seguimiento eliminado correctamente.');
    }
}
