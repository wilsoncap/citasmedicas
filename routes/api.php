<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/', function () {
    return response()->json(['message' => 'API de Citas Médicas operativa']);
});

Route::apiResource('doctores', \App\Src\Doctores\Controllers\DoctorController::class);
Route::apiResource('pacientes', \App\Src\Pacientes\Controllers\PacienteController::class);
Route::apiResource('citas', \App\Src\CitasMedicas\Controllers\CitaMedicaController::class);
