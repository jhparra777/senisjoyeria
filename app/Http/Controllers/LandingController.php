<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index() 
    { 
        return view('landing'); 
    }

    public function familia()
    {
        return view('partials.familia'); // O 'landing.familia' según la carpeta donde guardes tus vistas
    }

    public function empresas()
    {
        return view('partials.empresas'); // O 'landing.familia' según la carpeta donde guardes tus vistas
    }
}
