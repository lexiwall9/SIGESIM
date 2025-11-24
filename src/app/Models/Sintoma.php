<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sintoma extends Model
{
    protected $table = 'sintomas';
    public $timestamps = false;

    protected $fillable = [
        'cita_id', 'descripcion', 'validado', 'fecha_registro'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($sintoma) {
            $sintoma->fecha_registro = $sintoma->fecha_registro ?? now();
        });
    }

    public function cita()
    {
        return $this->belongsTo(Cita::class, 'cita_id');
    }
}
