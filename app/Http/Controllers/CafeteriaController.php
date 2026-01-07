<?php

namespace App\Http\Controllers;

use App\Models\Cafeteria;

class CafeteriaController extends Controller
{
    public function index()
    {
        $cafeterias = Cafeteria::all();
        return view('cafeterias.index', compact('cafeterias'));
    }
    public function show($id)
{
    $cafeteria = Cafeteria::with('menuItems')->findOrFail($id);
    return view('cafeterias.show', compact('cafeteria'));
}

}
