<?php

// use App\Models\Eleve;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\EleveController;
use App\Http\Controllers\SiteController;

Route::get('/', [SiteController::class, 'index']);
