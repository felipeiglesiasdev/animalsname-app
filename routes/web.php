<?php

use App\Http\Controllers\AnimalPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AnimalPageController::class, 'index']);
