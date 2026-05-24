<?php

namespace App\Http\Controllers;

use App\Models\Centro;

class CentroController extends Controller
{
    public function ver()
    {
        $centro = Centro::first();
        return view('compartido.centro', ['centro' => $centro]);
    }
}
