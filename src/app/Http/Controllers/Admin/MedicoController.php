<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medico;
use App\Models\Usuario;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    public function index()
    {
        $medicos = Medico::with('usuario')->get();
        return view('admin.medicos.index', compact('medicos'));
    }

    public function create()
    {
        // Solo traer usuarios con rol 'medico' que aún no tengan perfil médico
        $usuarios = Usuario::where('rol', 'medico')
            ->whereDoesntHave('medico')
            ->get();

        return view('admin.medicos.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'especialidad' => 'required|string|max:100',
            'horario' => 'nullable|string|max:255',
        ]);

        Medico::create($request->all());

        return redirect()->route('medicos.index')->with('success', 'Médico registrado correctamente.');
    }

    public function show(Medico $medico)
    {
        return view('admin.medicos.show', compact('medico'));
    }

    public function edit(Medico $medico)
    {
        $usuarios = Usuario::where('rol', 'medico')->get();
        return view('admin.medicos.edit', compact('medico', 'usuarios'));
    }

    public function update(Request $request, Medico $medico)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'especialidad' => 'required|string|max:100',
            'horario' => 'nullable|string|max:255',
        ]);

        $medico->update($request->all());

        return redirect()->route('medicos.index')->with('success', 'Médico actualizado correctamente.');
    }

    public function destroy(Medico $medico)
    {
        $medico->delete();
        return redirect()->route('medicos.index')->with('success', 'Médico eliminado correctamente.');
    }
}
