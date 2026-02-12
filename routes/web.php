<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyRecipeSharingApp;

Route::any('/{any}', [MyRecipeSharingApp::class, 'index'])
    ->where('any', '^(?!api|sanctum).*$');
