<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TraineeController;
use App\Http\Controllers\InstituteController;
use App\Http\Controllers\MunicipalityController;
use App\Http\Controllers\AppreciationController;
use App\Http\Controllers\SpecialtieController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/trainee/requests', [TraineeController::class, 'submitRequest']);
    Route::get('/trainee/requests', [TraineeController::class, 'requests']);

    Route::get('/institutes', [AuthController::class, 'getInstitutes']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/institute/requests', [InstituteController::class, 'requests']);
    Route::post('/institute/requests/{id}/process', [InstituteController::class, 'processRequest']);

    Route::post('/specialties', [SpecialtieController::class, 'addSpecialty']);
    Route::get('/specialties', [SpecialtieController::class, 'getSpecialties']);

    Route::get('/communes', [AuthController::class, 'getCommunes']);
});


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/municipality/requests', [MunicipalityController::class, 'requests']);
    Route::post('/municipality/requests/{id}/process', [MunicipalityController::class, 'processRequest']);
    Route::post('/municipality/requests/{id}/reject', [MunicipalityController::class, 'rejectRequest']);

    Route::post('/training-requests/appreciation', [AppreciationController::class, 'submiteAppreciation']);
});