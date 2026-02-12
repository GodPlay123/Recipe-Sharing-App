<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyRecipeSharingApp extends Controller
{
    public function index() {
        return view ('layouts.app');
    }
}
