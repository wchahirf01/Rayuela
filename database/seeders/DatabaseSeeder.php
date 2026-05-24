<?php

namespace Database\Seeders;

use App\Models\Alumno;
use App\Models\Centro;
use App\Models\Clase;
use App\Models\Modulo;
use App\Models\Profesor;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Centro
        $centro = new Centro();
        $centro->nombre    = 'I.E.S. Augustobriga';
        $centro->direccion = 'Antonio Concha, S/N';
        $centro->telefono  = '927016890';
        $centro->email     = 'ies.augustobriga@edu.juntaex.es';
        $centro->save();

        // Administrador
        $admin = new Usuario();
        $admin->nombre        = 'Admin';
        $admin->apellidos     = 'Rayuela';
        $admin->email         = 'admin@rayuela.es';
        $admin->password      = Hash::make('admin');
        $admin->fecharegistro = now();
        $admin->rol           = 'administrador';
        $admin->save();

        // Profesores
        $uIsaac = new Usuario();
        $uIsaac->nombre        = 'Isaac';
        $uIsaac->apellidos     = 'Exposito Lopez';
        $uIsaac->email         = 'isaac@rayuela.es';
        $uIsaac->password      = Hash::make('isaac');
        $uIsaac->fecharegistro = now();
        $uIsaac->rol           = 'profesor';
        $uIsaac->save();
        $pIsaac = new Profesor();
        $pIsaac->usuario_id     = $uIsaac->id;
        $pIsaac->numeroempleado = 'P001';
        $pIsaac->departamento   = 'Informatica';
        $pIsaac->save();

        $uRosa = new Usuario();
        $uRosa->nombre        = 'Rosa Maria';
        $uRosa->apellidos     = 'Mateos Vicente';
        $uRosa->email         = 'rosa@rayuela.es';
        $uRosa->password      = Hash::make('rosa');
        $uRosa->fecharegistro = now();
        $uRosa->rol           = 'profesor';
        $uRosa->save();
        $pRosa = new Profesor();
        $pRosa->usuario_id     = $uRosa->id;
        $pRosa->numeroempleado = 'P002';
        $pRosa->departamento   = 'Informatica';
        $pRosa->save();

        $uJose = new Usuario();
        $uJose->nombre        = 'Jose Fernando';
        $uJose->apellidos     = 'Pache Mateos';
        $uJose->email         = 'jose@rayuela.es';
        $uJose->password      = Hash::make('jose');
        $uJose->fecharegistro = now();
        $uJose->rol           = 'profesor';
        $uJose->save();
        $pJose = new Profesor();
        $pJose->usuario_id     = $uJose->id;
        $pJose->numeroempleado = 'P003';
        $pJose->departamento   = 'Informatica';
        $pJose->save();

        $uDaniel = new Usuario();
        $uDaniel->nombre        = 'Daniel';
        $uDaniel->apellidos     = 'Rodriguez Hernandez';
        $uDaniel->email         = 'daniel@rayuela.es';
        $uDaniel->password      = Hash::make('daniel');
        $uDaniel->fecharegistro = now();
        $uDaniel->rol           = 'profesor';
        $uDaniel->save();
        $pDaniel = new Profesor();
        $pDaniel->usuario_id     = $uDaniel->id;
        $pDaniel->numeroempleado = 'P004';
        $pDaniel->departamento   = 'Informatica';
        $pDaniel->save();

        $uAngeles = new Usuario();
        $uAngeles->nombre        = 'Maria Angeles';
        $uAngeles->apellidos     = 'Morcillo Prados';
        $uAngeles->email         = 'angeles@rayuela.es';
        $uAngeles->password      = Hash::make('angeles');
        $uAngeles->fecharegistro = now();
        $uAngeles->rol           = 'profesor';
        $uAngeles->save();
        $pAngeles = new Profesor();
        $pAngeles->usuario_id     = $uAngeles->id;
        $pAngeles->numeroempleado = 'P005';
        $pAngeles->departamento   = 'Orientacion';
        $pAngeles->save();

        $uMario = new Usuario();
        $uMario->nombre        = 'Mario';
        $uMario->apellidos     = 'Casas Escudero';
        $uMario->email         = 'mario@rayuela.es';
        $uMario->password      = Hash::make('mario');
        $uMario->fecharegistro = now();
        $uMario->rol           = 'profesor';
        $uMario->save();
        $pMario = new Profesor();
        $pMario->usuario_id     = $uMario->id;
        $pMario->numeroempleado = 'P006';
        $pMario->departamento   = 'Empresa';
        $pMario->save();

        // Alumno
        $uWissam = new Usuario();
        $uWissam->nombre        = 'Wissam';
        $uWissam->apellidos     = 'Chahir';
        $uWissam->email         = 'wissam@rayuela.es';
        $uWissam->password      = Hash::make('wissam');
        $uWissam->fecharegistro = now();
        $uWissam->rol           = 'alumno';
        $uWissam->save();
        $aWissam = new Alumno();
        $aWissam->usuario_id       = $uWissam->id;
        $aWissam->numeroexpediente = 'A001';
        $aWissam->curso            = '2DAW';
        $aWissam->save();

        // Clase
        $clase = new Clase();
        $clase->nombre        = '2DAW A';
        $clase->curso         = '2DAW';
        $clase->curso_escolar = '2025-2026';
        $clase->save();

        DB::table('matriculas')->insert([
            'alumno_id'  => $aWissam->id,
            'clase_id'   => $clase->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Modulos
        $m1 = new Modulo();
        $m1->nombre         = 'Desarrollo web en entorno servidor';
        $m1->codigo         = 'DWESV';
        $m1->horassemanales = 7;
        $m1->clase_id       = $clase->id;
        $m1->profesor_id    = $pRosa->id;
        $m1->save();

        $m2 = new Modulo();
        $m2->nombre         = 'Desarrollo web en entorno cliente';
        $m2->codigo         = 'DWENC';
        $m2->horassemanales = 6;
        $m2->clase_id       = $clase->id;
        $m2->profesor_id    = $pJose->id;
        $m2->save();

        $m3 = new Modulo();
        $m3->nombre         = 'Despliegue de aplicaciones web';
        $m3->codigo         = 'DEAPW';
        $m3->horassemanales = 3;
        $m3->clase_id       = $clase->id;
        $m3->profesor_id    = $pDaniel->id;
        $m3->save();

        $m4 = new Modulo();
        $m4->nombre         = 'Diseno de interfaces web';
        $m4->codigo         = 'DIINW';
        $m4->horassemanales = 6;
        $m4->clase_id       = $clase->id;
        $m4->profesor_id    = $pIsaac->id;
        $m4->save();

        $m5 = new Modulo();
        $m5->nombre         = 'Digitalizacion aplicada a los sectores productivos';
        $m5->codigo         = 'DASP';
        $m5->horassemanales = 2;
        $m5->clase_id       = $clase->id;
        $m5->profesor_id    = $pMario->id;
        $m5->save();

        $m6 = new Modulo();
        $m6->nombre         = 'Sostenibilidad aplicada al sistema productivo';
        $m6->codigo         = 'SASP';
        $m6->horassemanales = 2;
        $m6->clase_id       = $clase->id;
        $m6->profesor_id    = $pIsaac->id;
        $m6->save();

        $m7 = new Modulo();
        $m7->nombre         = 'Itinerario personal para la empleabilidad II';
        $m7->codigo         = 'IPEII';
        $m7->horassemanales = 2;
        $m7->clase_id       = $clase->id;
        $m7->profesor_id    = $pAngeles->id;
        $m7->save();

        $m8 = new Modulo();
        $m8->nombre         = 'Proyecto Intermodular';
        $m8->codigo         = 'PI';
        $m8->horassemanales = 5;
        $m8->clase_id       = $clase->id;
        $m8->profesor_id    = $pIsaac->id;
        $m8->save();

        $m9 = new Modulo();
        $m9->nombre         = 'Optativa';
        $m9->codigo         = 'OPT';
        $m9->horassemanales = 3;
        $m9->clase_id       = $clase->id;
        $m9->profesor_id    = $pRosa->id;
        $m9->save();
    }
}
