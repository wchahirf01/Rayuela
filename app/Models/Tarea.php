<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $table = 'tareas';

    protected $fillable = ['titulo', 'descripcion', 'fechaasignacion', 'fechalimiteentrega', 'modulo_id', 'profesor_id'];

    public function modulo()
    {
        return $this->belongsTo(Modulo::class, 'modulo_id');
    }

    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'profesor_id');
    }

    public function entregas()
    {
        return $this->hasMany(Entrega::class, 'tarea_id');
    }
}
