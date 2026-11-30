<?php

use App\Http\Controllers\ContatoPaginaController;
use App\Http\Controllers\DadosContatoJsController;
use App\Http\Controllers\DadosServicosJsController;
use App\Http\Controllers\DuvidasPaginaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\PreferenciasController;
use App\Http\Controllers\PrivacidadePaginaController;
use App\Http\Controllers\ServicosPaginaController;
use App\Http\Controllers\SimuladorPaginaController;
use App\Http\Controllers\SobrePaginaController;
use App\Http\Controllers\TemaCssController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->name('inicio');
Route::get('/servicos', ServicosPaginaController::class)->name('servicos');
Route::get('/simulador', SimuladorPaginaController::class)->name('simulador');
Route::get('/sobre', SobrePaginaController::class)->name('sobre');
Route::get('/duvidas', DuvidasPaginaController::class)->name('duvidas');
Route::get('/contato', ContatoPaginaController::class)->name('contato');
Route::get('/privacidade', PrivacidadePaginaController::class)->name('privacidade');

// Botões de tema e de animação (links comuns, sem JavaScript)
Route::get('/preferencias/tema', [PreferenciasController::class, 'alternarTema'])->name('preferencias.tema');
Route::get('/preferencias/animacao', [PreferenciasController::class, 'alternarAnimacao'])->name('preferencias.animacao');

// Cores da marca vindas do banco (precisa vir depois de style.css).
Route::get('/css/tema.css', TemaCssController::class)->name('tema.css');

// Dados de contato para o JavaScript (precisa vir antes de js/dados.js).
Route::get('/js/dados-contato.js', DadosContatoJsController::class)->name('dados-contato.js');
Route::get('/js/dados-servicos.js', DadosServicosJsController::class)->name('dados-servicos.js');

// Endereços do site estático antigo (favoritos, links externos, Google):
// levam às páginas novas, mantendo os parâmetros (ex.: ?servico=2 ou
// ?assunto=...&mensagem=..., que abrem o serviço ou preenchem o formulário).
Route::permanentRedirect('/index.html', '/');
foreach (['servicos', 'simulador', 'sobre', 'duvidas', 'contato'] as $pagina) {
    Route::get("/paginas/{$pagina}.html", fn (Request $request) => redirect()->route($pagina, $request->query(), 301));
}
