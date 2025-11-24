<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $table = 'citas';
    public $timestamps = false;

    protected $fillable = [
        'paciente_id', 'medico_id', 'fecha', 'hora',
        'especialidad', 'sintomas', 'nivel_urgencia',
        'estado', 'fecha_solicitud', 'fecha_confirmacion'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($cita) {
            $cita->fecha_solicitud = $cita->fecha_solicitud ?? now();
        });
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'medico_id');
    }

    public function notificaciones()
    {
        return $this->hasMany(Notificacion::class, 'cita_id');
    }

    public function sintomas()
    {
        return $this->hasMany(Sintoma::class, 'cita_id');
    }

    public function seguimientos()
    {
        return $this->hasMany(Seguimiento::class, 'cita_id');
    }
}
