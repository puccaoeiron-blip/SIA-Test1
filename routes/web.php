<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuItemController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    return view('test');
});

// Menu Items
Route::get('/menu',             [MenuItemController::class, 'index']);
Route::post('/menu',            [MenuItemController::class, 'store']);
Route::put('/menu/{menuItem}',  [MenuItemController::class, 'update']);
Route::delete('/menu/{menuItem}', [MenuItemController::class, 'destroy']);