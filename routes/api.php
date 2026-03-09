<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Dish;
use App\Http\Controllers\DishController;


Route::get('/ping', function (Request $request) {
    return response()->json(['message' => 'pong'], 200);
});


Route::get('/dishes', [DishController::class, 'index']);
Route::post('/dishes', [DishController::class, 'store']);
Route::show('/dishes/{id}', [DishController::class, 'show']);
Route::put('/dishes/{id}', [DishController::class, 'update']);
Route::delete('/dishes/{id}', [DishController::class, 'destroy']);

