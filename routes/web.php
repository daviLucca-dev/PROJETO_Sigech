<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SplashPage;
use App\Http\Controllers\LoginPage;
use App\Http\Controllers\FuncionarioHome;
use App\Http\Controllers\RetirarChave;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\LogadoWebMiddleware;
use App\Http\Middleware\LogadoAdminMiddleware;
use App\Http\Controllers\DevolverChave;
use App\Http\Controllers\MinhasMovimentacoes;
use App\Http\Controllers\Historico;
use App\Http\Controllers\Perfil;
use App\Http\Controllers\Ajuda;

Route::get('/', function () {
    return view('/SplashPage');
});

Route::get('/SplashPage', [SplashPage::class, 'SplashPage']);

Route::get('/LoginPage', [LoginPage::class, 'LoginPage']);

Route::get('/login', [LoginController::class, 'mostrarLogin'])
    ->name('login');

// Páginas de funcionários: exigem autenticação válida.
Route::middleware(LogadoWebMiddleware::class)->group(function () {

    Route::get('/FuncionarioHome', [FuncionarioHome::class, 'FuncionarioHome'])
        ->name('funcionario.home');

    Route::get('/home', [homeController::class, 'mostrarHome'])
        ->name('home');

    Route::get('/RetirarChave', [RetirarChave::class, 'RetirarChave'])
        ->name('retirar.chave');

    Route::post('/RetirarChave/confirmar', [RetirarChave::class, 'registrarRetirada'])
        ->name('retirar.chave.confirmar');

    Route::get('/DevolverChave', [DevolverChave::class, 'DevolverChave'])
        ->name('devolver.chave');

    Route::post('/DevolverChave/confirmar', [DevolverChave::class, 'registrarDevolucao'])
        ->name('devolver.chave.confirmar');

    Route::get('/MinhasMovimentacoes', [MinhasMovimentacoes::class, 'MinhasMovimentacoes'])
    ->name('minhas.movimentacoes');

    Route::get('/Historico', [Historico::class, 'Historico'])
        ->name('historico');

    Route::get('/Perfil', [Perfil::class, 'Perfil'])
        ->name('perfil');

    Route::get('/Ajuda', [Ajuda::class, 'Ajuda'])
        ->name('ajuda');

});

// Páginas administrativas: exigem autenticação e permissão de gestor.
Route::get('/painel', [AdminController::class, 'mostrarAdmin'])
    ->middleware(LogadoAdminMiddleware::class)
    ->name('painel');
