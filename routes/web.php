<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;

Route::get('/', function () {
    return redirect()->route('tamu.index');
});

Route::resource('tamu', TamuController::class);