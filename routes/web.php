<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'check.license'])->group(function () {
    Route::get('/dashboard', function () {
        return "Acesso liberado — licença válida!";
    });
});

Route::middleware(['auth', 'check.permissions:editar_usuario,excluir_usuario'])->group(function () {
    Route::get('/admin/users', function () {
        return "Acesso liberado — permissões ok!";
    });
});