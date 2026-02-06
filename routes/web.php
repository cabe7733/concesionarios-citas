<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí se definen las rutas web para la aplicación.
| Todas las rutas SPA se manejan por Vue Router.
|
*/

// Ruta principal que carga la aplicación Vue
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
