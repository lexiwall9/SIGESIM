<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Usuario extends Model
{
    protected $table = 'usuarios';
    public $timestamps = false;

    protected $fillable = [
        'nombre', 'apellido', 'email', 'password_hash',
        'rol', 'fecha_registro', 'estado'
    ];

    protected $hidden = ['password_hash'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($usuario) {
            $usuario->fecha_registro = $usuario->fecha_registro ?? now();
        });
    }


    public function paciente()
    {
        return $this->hasOne(Paciente::class, 'usuario_id');
    }

    public function medico()
    {
        return $this->hasOne(Medico::class, 'usuario_id');
    }

    public function notificaciones()
    {
        return $this->hasMany(Notificacion::class, 'usuario_id');
    }
    public function up()
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->boolean('estado')->default(true); // true: activo, false: inactivo
        });
    }

}
