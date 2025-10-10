<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContabilidadController extends Controller
{
    /**
     * Display the main accounting & reports page.
     */
    public function index()
    {
        return view('contabilidad-reportes.index');
    }
}
