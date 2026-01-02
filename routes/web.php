<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Welcome to Gara Oto API',
        'version' => '1.0.0',
    ]);
});
