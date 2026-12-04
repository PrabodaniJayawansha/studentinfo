<?php

use Illuminate\Support\Facades\Route;

Route::get('/message', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Hello from Laravel API!'
    ]);
});