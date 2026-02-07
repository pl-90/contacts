<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/contacts');
});

Route::prefix('contacts')->group(function () {
    Route::get('/create', [ContactController::class, 'create'])->name('contacts.create');
    Route::get('/{contact}/edit', [ContactController::class, 'edit'])->name('contacts.edit');
    
    Route::delete('/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');
    Route::get('/{contact}', [ContactController::class, 'show'])->name('contacts.show');
    
    Route::get('/', [ContactController::class, 'index'])->name('contacts.index');
    Route::post('/', [ContactController::class, 'store'])->name('contacts.store');
    Route::put('/{contact}', [ContactController::class, 'update'])->name('contacts.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
