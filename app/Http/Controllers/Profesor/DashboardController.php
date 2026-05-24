<?php

namespace App\Http\Controllers\Profesor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $profesor = Auth::user()->profesor;
        $modulos  = $profesor->modulos()->get();

        return view('profesor.dashboard', compact('modulos'));
    }
}
