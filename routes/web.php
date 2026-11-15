<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::livewire('santri', 'pages::pondok.santri')->name('santri.index');
    Route::livewire('pendaftaran', 'pages::pondok.pendaftaran')->name('pendaftaran.index');
    Route::livewire('tahfidz', 'pages::pondok.tahfidz')->name('tahfidz.index');
    Route::livewire('akademik', 'pages::pondok.akademik')->name('akademik.index');
    Route::livewire('absensi', 'pages::pondok.absensi')->name('absensi.index');
    Route::livewire('keuangan', 'pages::pondok.keuangan')->name('keuangan.index');
    Route::livewire('kedisiplinan', 'pages::pondok.kedisiplinan')->name('kedisiplinan.index');
    Route::livewire('informasi', 'pages::pondok.informasi')->name('informasi.index');
});

require __DIR__.'/settings.php';
