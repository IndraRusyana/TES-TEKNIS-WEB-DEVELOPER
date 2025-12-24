<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\JabatanController; 
use App\Http\Controllers\SkpdController;    
use App\Http\Controllers\UnitKerjaController; 
use App\Http\Middleware\CheckStaticToken;

Route::get('/test', function () {
    return response()->json(['message' => 'API Masuk!']);
});

Route::middleware([CheckStaticToken::class])->group(function () {
    
    // Resource Route otomatis membuat index, store, show, update, destroy
    Route::apiResource('jabatan', JabatanController::class);
    Route::apiResource('skpd', SkpdController::class);
    Route::apiResource('unit-kerja', UnitKerjaController::class);
    Route::apiResource('pegawai', PegawaiController::class);

});