<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use App\Models\Cita;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CitaController extends Controller
{
    public function index()
    {
        $medicoId = session('usuario.medico_id');
        if (!$medicoId) return redirect('/login')->with('error', 'Acceso no autorizado.');

        $hoy = Carbon::today();
        $proximos = Carbon::today()->addDays(5);

        $citas = Cita::with('paciente.usuario')
            ->where('medico_id', $medicoId)
            ->whereBetween('fecha', [$hoy, $proximos])
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get()
            ->groupBy('fecha');

        return view('medico.citas.index', compact('citas'));
    }

    public function create()
    {
        $pacientes = Paciente::with('usuario')->get();
        return view('medico.citas.create', compact('pacientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required',
            'especialidad' => 'required|string',
            'nivel_urgencia' => 'required|string',
        ]);

        $medicoId = session('usuario.medico_id');

        Cita::create([
            'medico_id' => $medicoId,
            'paciente_id' => $request->paciente_id,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'especialidad' => $request->especialidad,
            'nivel_urgencia' => $request->nivel_urgencia,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('medico.citas.index')->with('success', 'Cita registrada correctamente.');
    }

    public function edit($id)
    {
        $medicoId = session('usuario.medico_id');
        $cita = Cita::where('medico_id', $medicoId)->findOrFail($id);
        $pacientes = Paciente::with('usuario')->get();

        return view('medico.citas.edit', compact('cita', 'pacientes'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'fecha' => 'required|date',
            'hora' => 'required',
            'especialidad' => 'required|string',
            'nivel_urgencia' => 'required|string',
            'estado' => 'required|string',
        ]);

        $medicoId = session('usuario.medico_id');
        $cita = Cita::where('medico_id', $medicoId)->findOrFail($id);

        $cita->update($request->only([
            'paciente_id', 'fecha', 'hora',
            'especialidad', 'nivel_urgencia', 'estado'
        ]));

        return redirect()->route('medico.citas.index')->with('success', 'Cita actualizada correctamente.');
    }

    public function destroy($id)
    {
        $medicoId = session('usuario.medico_id');
        $cita = Cita::where('medico_id', $medicoId)->findOrFail($id);
        $cita->delete();

        return redirect()->route('medico.citas.index')->with('success', 'Cita eliminada correctamente.');
    }
}
