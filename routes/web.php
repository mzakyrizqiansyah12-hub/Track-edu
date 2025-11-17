<?php

use App\Http\Controllers\KursusController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/DaftarKursus', [KursusController::class, 'index'])->name('kursus.index');
    Route::post('/admin', [KursusController::class, 'create'])->name('admin.create');
    Route::post('/admin', [KursusController::class, 'store'])->name('admin.store');
});

Route::middleware('auth')->group(function(){

    Route::get('/DaftarKursus', [KursusController::class, 'index'])->name('kursus.index');

    Route::middleware('roleadmin:admin')->group(function(){
        Route::get('admin', [KursusController::class, 'create'])->name('admin.create');
    

    Route::post('/admin/kursus', [KursusController::class, 'store'])->name('admin.store');
        
    });

});
require __DIR__.'/auth.php';
