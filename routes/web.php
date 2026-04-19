<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BirthdayController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/api/birthday/create', [BirthdayController::class, 'create']);
Route::get('/api/birthday/{slug}', [BirthdayController::class, 'show']);