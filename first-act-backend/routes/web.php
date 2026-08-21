<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => config('app.name'),
        'message' => 'Class Schedule System API',
        'login' => url('/api/login'),
    ]);
});
