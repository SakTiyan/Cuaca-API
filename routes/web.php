<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controllernya;

Route::redirect('/', '/cuaca');

Route::get('/cuaca', [Controllernya::class, 'index']);
