<?php

use App\Http\Controllers\PetController;
use Illuminate\Support\Facades\Route;

Route::get('pets/findByStatus/{status}', [PetController::class, 'findByStatus'])
    ->whereIn('status', ['available', 'pending', 'sold']);
Route::apiResource('pets', PetController::class)->only([
    'store', 'show', 'update', 'destroy',
]);
