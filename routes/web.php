<?php

use Illuminate\Support\Facades\Route;

Route::get('/home',[ProdutoWebController::class, 'index'])->name('produto.index');
Route::get('/create',[ProdutoWebController::class, 'create'])->name('produto.create');
Route::get('/store',[ProdutoWebController::class, 'store'])->name('produto.store');
Route::get('/update/{id}',[ProdutoWebController::class,'update'])->name('produto.update');
Route::get('/delete/{id}',[ProdutoWebController::class, 'destroy'])->name('produto.destroy');