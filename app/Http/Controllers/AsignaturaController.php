<?php

namespace App\Http\Controllers;

use App\Models\Asignatura;
use Illuminate\Http\Request;

class AsignaturaController extends Controller
{
    public function crearForm(){
        return view('create');
    }
    public function crear(Request $request){
         // Validación de campos
    $request->validate([
        'nombre' => 'required|string|max:200',
        'nivel'  => 'required|string|max:30'
    ]);

    Asignatura::create([
        'nombre' => $request->nombre,
        'nivel'  => $request->nivel
    ]);

    return redirect()->route('lista');
    }
    public function lista(){
        $asignaturas=Asignatura::get();
        return view('index',compact('asignaturas'));
    }
}
