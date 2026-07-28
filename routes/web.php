<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotesController;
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

Route::get('/', [NotesController::class, 'index'])->name('main');
Route::get('/brest', [NotesController::class, 'brest'])->name('brest');
Route::get('/lida', [NotesController::class, 'lida'])->name('lida');
Route::get('/baranovichi', [NotesController::class, 'baranovichi'])->name('baranovichi');
Route::get('/grodno', [NotesController::class, 'grodno'])->name('grodno');
Route::get('/brest-second', [NotesController::class, 'brestSecond'])->name('brest-second');
Route::get('/brest-third', [NotesController::class, 'brestThird'])->name('brest-third');
Route::get('/vitebsk', [NotesController::class, 'vitebsk'])->name('vitebsk');
Route::get('/nesvizh', [NotesController::class, 'nesvizh'])->name('nesvizh');
Route::get('/grodno-second', [NotesController::class, 'grodnoSecond'])->name('grodno-second');
Route::get('/mogilev', [NotesController::class, 'mogilev'])->name('mogilev');
Route::get('/zaslavl', [NotesController::class, 'zaslavl'])->name('zaslavl');
Route::get('/stankovo', [NotesController::class, 'stankovo'])->name('stankovo');
Route::get('/dzerzhinsk', [NotesController::class, 'dzerzhinsk'])->name('dzerzhinsk');
Route::get('/grodno-third', [NotesController::class, 'grodnoThird'])->name('grodno-third');
Route::get('/brest-fourth', [NotesController::class, 'brestFourth'])->name('brest-fourth');
Route::get('/brest-fifth', [NotesController::class, 'brestFifth'])->name('brest-fifth');
Route::get('/grodno-fourth', [NotesController::class, 'grodnoFourth'])->name('grodno-fourth');
Route::get('/brest-sixth', [NotesController::class, 'brestSixth'])->name('brest-sixth');
Route::get('/brest-seventh', [NotesController::class, 'brestSeventh'])->name('brest-seventh');
Route::get('/murovanka', [NotesController::class, 'murovanka'])->name('murovanka');
Route::get('/mir', [NotesController::class, 'mir'])->name('mir');
Route::get('/blon', [NotesController::class, 'blon'])->name('blon');
Route::get('/borisov', [NotesController::class, 'borisov'])->name('borisov');
Route::get('/bobruisk', [NotesController::class, 'bobruisk'])->name('bobruisk');
Route::get('/gomel', [NotesController::class, 'gomel'])->name('gomel');
Route::get('/chernavicy', [NotesController::class, 'chernavicy'])->name('chernavicy');
Route::get('/kamenec', [NotesController::class, 'kamenec'])->name('kamenec');
Route::get('/polock', [NotesController::class, 'polock'])->name('polock');
Route::get('/khatyn', [NotesController::class, 'khatyn'])->name('khatyn');
Route::get('/logoysk', [NotesController::class, 'logoysk'])->name('logoysk');
Route::get('/borisov-two', [NotesController::class, 'borisovtwo'])->name('borisov-two');
Route::get('/nanosy', [NotesController::class, 'nanosy'])->name('nanosy');
Route::get('/orsha', [NotesController::class, 'orsha'])->name('orsha');
Route::get('/brest-eighth', [NotesController::class, 'bresteighth'])->name('brest-eighth');
Route::get('/dukora', [NotesController::class, 'dukora'])->name('dukora');