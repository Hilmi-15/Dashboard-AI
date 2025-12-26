<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeopleController;

// ✅ Cara modern (Laravel 10+ sampai Laravel 12)
Route::post('/people/store', [PeopleController::class, 'store'])->name('api.people.store');
