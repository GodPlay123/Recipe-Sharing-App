<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;

Route::resource('recipes', RecipeController::class);

Route::fallback(function () {
    return response()->json(['message' => 'API route not found'], 404);
});
