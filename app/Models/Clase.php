<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Clase extends Model
{
    protected $table = 'clases';

    protected $fillable = ['nombre', 'curso', 'curso_escolar'];

    public function modulos()
    {
        return $this->hasMany(Modulo::class, 'clase_id');
    }

    public function getAlumnos()
    {
        $matriculas = DB::table('matriculas')->where('clase_id', $this->id)->get();
        $alumnos = [];
        foreach ($matriculas as $m) {
            $alumno = Alumno::find($m->alumno_id);
            if ($alumno) {
                $alumnos[] = $alumno;
            }
        }
        return $alumnos;
    }
}
