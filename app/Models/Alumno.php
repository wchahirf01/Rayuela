<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Alumno extends Model
{
    protected $table = 'alumnos';

    protected $fillable = ['usuario_id', 'numeroexpediente', 'curso'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function getClases()
    {
        $matriculas = DB::table('matriculas')->where('alumno_id', $this->id)->get();
        $clases = [];
        foreach ($matriculas as $m) {
            $clase = Clase::find($m->clase_id);
            if ($clase) {
                $clases[] = $clase;
            }
        }
        return $clases;
    }

    public function entregas()
    {
        return $this->hasMany(Entrega::class, 'alumno_id');
    }
}
