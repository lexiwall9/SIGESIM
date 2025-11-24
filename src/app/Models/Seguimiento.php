<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seguimiento extends Model
{
    protected $table = 'seguimientos';
    public $timestamps = false;

    protected $fillable = [
        'cita_id', 'paciente_id', 'notas', 'fecha'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($seguimiento) {
            $seguimiento->fecha = $seguimiento->fecha ?? now();
        });
    }

    public function cita()
    {
        return $this->belongsTo(Cita::class, 'cita_id');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }
}
