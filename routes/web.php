<?php

use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('search');
});

Route::get('/api/properties', [PropertyController::class, 'search']);
