<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modulo extends Model
{
    protected $table = 'modulos';

    protected $fillable = ['nombre', 'codigo', 'horassemanales', 'descripcion', 'clase_id', 'profesor_id'];

    public function clase()
    {
        return $this->belongsTo(Clase::class, 'clase_id');
    }

    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'profesor_id');
    }

    public function anuncios()
    {
        return $this->hasMany(Anuncio::class, 'modulo_id')->orderBy('fechapublicacion', 'desc');
    }

    public function materiales()
    {
        return $this->hasMany(Material::class, 'modulo_id')->orderBy('fechasubida', 'desc');
    }

    public function tareas()
    {
        return $this->hasMany(Tarea::class, 'modulo_id')->orderBy('fechalimiteentrega');
    }
}
