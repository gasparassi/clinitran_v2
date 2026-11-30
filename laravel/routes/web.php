<?php

use App\Http\Controllers\ContatoPaginaController;
use App\Http\Controllers\DadosContatoJsController;
use App\Http\Controllers\DadosServicosJsController;
use App\Http\Controllers\DuvidasPaginaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\ServicosPaginaController;
use App\Http\Controllers\SobrePaginaController;
use App\Http\Controllers\TemaCssController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->name('inicio');
Route::get('/servicos', ServicosPaginaController::class)->name('servicos');
Route::get('/sobre', SobrePaginaController::class)->name('sobre');
Route::get('/duvidas', DuvidasPaginaController::class)->name('duvidas');
Route::get('/contato', ContatoPaginaController::class)->name('contato');

// Cores da marca vindas do banco (precisa vir depois de style.css).
Route::get('/css/tema.css', TemaCssController::class)->name('tema.css');

// Dados de contato para o JavaScript (precisa vir antes de js/dados.js).
Route::get('/js/dados-contato.js', DadosContatoJsController::class)->name('dados-contato.js');
Route::get('/js/dados-servicos.js', DadosServicosJsController::class)->name('dados-servicos.js');

// As páginas estáticas em public/paginas/ ainda apontam para "../index.html".
// Enquanto não forem migradas para Blade, esse endereço leva à página inicial.
Route::permanentRedirect('/index.html', '/');

// Páginas já migradas: o endereço antigo leva ao novo, mantendo os
// parâmetros (o JS de serviços e do simulador abre o formulário com
// ?assunto=...&mensagem=... já preenchidos).
foreach (['servicos', 'sobre', 'duvidas', 'contato'] as $pagina) {
    Route::get("/paginas/{$pagina}.html", fn (Request $request) => redirect()->route($pagina, $request->query(), 301));
}
