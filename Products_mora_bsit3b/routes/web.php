<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/listproduct', [ProductController::class, 'productinfo']);
Route::get('/productarray', [ProductController::class, 'productarray']);
Route::get('/productwith', [ProductController::class, 'productWith']);
Route::get('/productcompact', [ProductController::class, 'productcompact']);
Route::get('/listmaster', [ProductController::class, 'productmasterlist'])->name('product.list');
Route::post('/product/add', [ProductController::class,'addproduct'])->name('product.add');
Route::get('/product/edit/{index}', [ProductController::class, 'editproduct'])->name('product.edit');
Route::post('/product/{index}', [ProductController::class, 'updateproduct'])->name('product.update');
Route::delete('/product/delete/{index}', [ProductController::class, 'deleteproduct'])->name('product.delete');
Route::get('/listproduct', [ProductController::class, 'productinfo']);