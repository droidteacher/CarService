<?php

use App\Http\Controllers\CarServiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get("/clients", [CarServiceController::class, 'clients']);
Route::get("/clientcars/{id}", [CarServiceController::class, 'carsForClient']);
Route::get("/searchbyname/{expr}", [CarServiceController::class, 'searchByName']);
Route::get("/searchbyidcard/{expr}", [CarServiceController::class, 'searchByIdCard']);


// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
