<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransferController;

Route::get('/', [TransferController::class, 'index']);
Route::post('/transfer', [TransferController::class, 'transfer'])->name('transfer');

Route::get('/app', fn () => view('app'));
