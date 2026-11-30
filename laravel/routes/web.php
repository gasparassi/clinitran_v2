<?php

use App\Http\Controllers\InicioController;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->name('inicio');

// As páginas estáticas em public/paginas/ ainda apontam para "../index.html".
// Enquanto não forem migradas para Blade, esse endereço leva à página inicial.
Route::permanentRedirect('/index.html', '/');
