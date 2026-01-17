<?php

use Illuminate\Support\Facades\Route;
// use Illuminate\Http\Request;
// use App\Models\User;


// routes/web.php

use App\Http\Controllers\UserController;

// routes/web.php





Route::post('/register', [UserController::class, 'user_register']);
Route::post('/login', [UserController::class, 'user_login']);
Route::post('/logout', [UserController::class, 'user_logout']);
Route::get('/user', [UserController::class, 'getUser'])->middleware('auth:sanctum');

Route::get('/debug-session', function () {
    return [
        'session_id' => session()->getId(),
        'csrf_token' => csrf_token(),
        'middleware' => 'web middleware is active!'
    ];
});