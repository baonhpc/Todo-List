<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\HomeController;


require __DIR__.'/auth.php';

Route::get('/', function () {
    return view('welcome');
});
Route::get('/Project', [HomeController::class, 'index'])->name('Project');
