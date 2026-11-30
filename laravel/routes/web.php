<?php

use App\Http\Controllers\DadosContatoJsController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\TemaCssController;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->name('inicio');

// Cores da marca vindas do banco (precisa vir depois de style.css).
Route::get('/css/tema.css', TemaCssController::class)->name('tema.css');

// Dados de contato para o JavaScript (precisa vir antes de js/dados.js).
Route::get('/js/dados-contato.js', DadosContatoJsController::class)->name('dados-contato.js');

// As páginas estáticas em public/paginas/ ainda apontam para "../index.html".
// Enquanto não forem migradas para Blade, esse endereço leva à página inicial.
Route::permanentRedirect('/index.html', '/');
