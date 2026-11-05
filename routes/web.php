<?php

use App\Livewire\AdminPanel;
use App\Livewire\HomePage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('home');
Route::get('/login', fn () => redirect()->route('home'))->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/painel', AdminPanel::class)->name('painel');
    Route::get('/admin', fn () => redirect()->route('painel'))->name('admin');
});
