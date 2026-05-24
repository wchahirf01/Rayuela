<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';

    protected $fillable = ['nombre', 'apellidos', 'email', 'password', 'telefono', 'fecharegistro', 'rol'];

    public function alumno()
    {
        return $this->hasOne(Alumno::class, 'usuario_id');
    }

    public function profesor()
    {
        return $this->hasOne(Profesor::class, 'usuario_id');
    }
}
