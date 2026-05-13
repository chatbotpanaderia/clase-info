<?php

use Illuminate\Support\Facades\Route;
use App\Models\Universidad;
use App\Models\Carrera;
use App\Models\Aspirante;
use Illuminate\Http\Request;

//Ruta para probar Tailwind
Route::get('/app', function () {
    return view('layout.app');
});

//Ruta para probar Tailwind
Route::get('/', function () {
    return view('universidad');
});
//examen 
Route::get('/examen', function () {
    return view('examen');
});

//Ruta para universidades

Route::get('/', function () {
    $universidades = Universidad::latest()->get();
    return view('universidad', compact('universidades'));
});

//Ruta Universidad-detalle
Route::get('/universidades/{universidad}', function (Universidad $universidad) {
    $universidad->load('carreras');
    return view('universidad-detalle', compact('universidad'));
})->name('universidades.show');

// Ruta para listado de carreras
Route::get('/carreras', function () {
    $carreras = Carrera::latest()->get(); 

    return view('carrera', compact('carreras'));
})->name('carreras.index');

Route::get('/carreras/{carrera}', function (Carrera $carrera) {
    return view('carrera_show', compact('carrera'));
})->name('carreras.show');

// 1. Ruta GET para mostrar la vista de contacto
Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');

// 2. Ruta POST para enviar formulario
Route::post('/contacto', function (Request $request) {
    $datos = $request->validate([
        'nombre_completo' => 'required|string|max:255',
        'correo' => 'required|email|max:255',
        'telefono' => 'required|string|max:20',
        'pregunta' => 'required|string|max:1000',
    ]);

    Aspirante::create($datos);

    return redirect()
        ->route('contacto')
        ->with('success', 'Tu pregunta fue enviada correctamente.');
})->name('contacto.envia');