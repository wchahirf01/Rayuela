<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profesor extends Model
{
    protected $table = 'profesores';

    protected $fillable = ['usuario_id', 'numeroempleado', 'departamento'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function modulos()
    {
        return $this->hasMany(Modulo::class, 'profesor_id');
    }
}
