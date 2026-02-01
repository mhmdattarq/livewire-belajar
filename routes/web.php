<?php

use App\Http\Controllers\KecamatanController;
use App\Livewire\Dashboard\DashboardIndex;
use App\Livewire\Kecamatan\KecamatanCreate;
use App\Livewire\Kecamatan\KecamatanData;
use Illuminate\Support\Facades\Route;


Route::livewire('/', DashboardIndex::class)->name('dashboard');
//
Route::prefix('kecamatan')->group(function () {
    Route::name('kecamatan.')->group(function () {
        Route::get('/datatable', [KecamatanController::class, 'dataDt'])->name('Dt');
        Route::livewire('/data', KecamatanData::class)->name('data');
        Route::livewire('/create', KecamatanCreate::class)->name('create');
    });
});