
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AmbienteController;
use App\Http\Controllers\ChaveController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\MovimentacaoController;
use App\Http\Controllers\OcorrenciaController;
use App\Http\Middleware\ApiAuthMiddleware;
use App\Http\Middleware\AdminMiddleware;

// Login público
Route::post('/login', [UsuarioController::class, 'login']);

// Rotas para funcionários e gestores autenticados
Route::middleware(ApiAuthMiddleware::class)->group(function () {

    Route::post('/logout', [UsuarioController::class, 'logout']);

    // Consultas de ambientes
    Route::get('/ver_ambiente', [AmbienteController::class, 'ver_ambiente']);
    Route::get('/listar_ambientes', [AmbienteController::class, 'listar_ambientes']);
    Route::get('/listar_ambientes_simples', [AmbienteController::class, 'listar_ambientes_simples']);

    // Consultas de chaves
    Route::get('/ver_chave', [ChaveController::class, 'ver_chave']);
    Route::get('/listar_chaves', [ChaveController::class, 'listar_chaves']);
    Route::get('/listar_chaves_simples', [ChaveController::class, 'listar_chaves_simples']);

    // Registro de movimentações
    Route::post('/salvar_movimentacao', [MovimentacaoController::class, 'salvar_movimentacao']);

    // Registro de ocorrências
    Route::post('/salvar_ocorrencia', [OcorrenciaController::class, 'salvar_ocorrencia']);

    Route::post('/perfil/alterar-senha', [UsuarioController::class, 'alterar_senha']);
});

// Rotas exclusivas para gestores
Route::middleware(AdminMiddleware::class)->group(function () {

    // Usuários
    Route::post('/salvar_usuario', [UsuarioController::class, 'salvar_usuario']);
    Route::get('/ver_usuario', [UsuarioController::class, 'ver_usuario']);
    Route::get('/listar_usuarios', [UsuarioController::class, 'listar_usuarios']);
    Route::get('/listar_usuarios_simples', [UsuarioController::class, 'listar_usuarios_simples']);
    Route::put('/alterar_usuario', [UsuarioController::class, 'alterar_usuario']);
    Route::delete('/deletar_usuario', [UsuarioController::class, 'deletar_usuario']);

    // Ambientes
    Route::post('/salvar_ambiente', [AmbienteController::class, 'salvar_ambiente']);
    Route::put('/alterar_ambiente', [AmbienteController::class, 'alterar_ambiente']);
    Route::delete('/deletar_ambiente', [AmbienteController::class, 'deletar_ambiente']);

    // Chaves
    Route::post('/salvar_chave', [ChaveController::class, 'salvar_chave']);
    Route::put('/alterar_chave', [ChaveController::class, 'alterar_chave']);
    Route::delete('/deletar_chave', [ChaveController::class, 'deletar_chave']);

    // Funcionários
    Route::post('/salvar_funcionario', [FuncionarioController::class, 'salvar_funcionario']);
    Route::get('/ver_funcionario', [FuncionarioController::class, 'ver_funcionario']);
    Route::get('/listar_funcionarios', [FuncionarioController::class, 'listar_funcionarios']);
    Route::get('/listar_funcionarios_simples', [FuncionarioController::class, 'listar_funcionarios_simples']);
    Route::put('/alterar_funcionario', [FuncionarioController::class, 'alterar_funcionario']);
    Route::delete('/deletar_funcionario', [FuncionarioController::class, 'deletar_funcionario']);

    // Movimentações
    Route::get('/ver_movimentacao', [MovimentacaoController::class, 'ver_movimentacao']);
    Route::get('/listar_movimentacoes', [MovimentacaoController::class, 'listar_movimentacoes']);
    Route::get('/listar_movimentacoes_simples', [MovimentacaoController::class, 'listar_movimentacoes_simples']);
    Route::put('/alterar_movimentacao', [MovimentacaoController::class, 'alterar_movimentacao']);
    Route::delete('/deletar_movimentacao', [MovimentacaoController::class, 'deletar_movimentacao']);

    // Ocorrências
    Route::get('/ver_ocorrencia', [OcorrenciaController::class, 'ver_ocorrencia']);
    Route::get('/listar_ocorrencias', [OcorrenciaController::class, 'listar_ocorrencias']);
    Route::get('/listar_ocorrencias_simples', [OcorrenciaController::class, 'listar_ocorrencias_simples']);
    Route::put('/alterar_ocorrencia', [OcorrenciaController::class, 'alterar_ocorrencia']);
    Route::delete('/deletar_ocorrencia', [OcorrenciaController::class, 'deletar_ocorrencia']);
});
