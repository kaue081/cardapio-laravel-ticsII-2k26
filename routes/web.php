<?php

use App\Livewire\AdminPanel;
use App\Livewire\FavoritesReviewsPage;
use App\Livewire\HomePage;
use App\Livewire\TableLocationPage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('home');
Route::get('/login', fn () => redirect()->route('home'))->name('login');
Route::get('/mesa/{token}', TableLocationPage::class)->name('mesa.show');

Route::middleware('auth')->group(function () {
    Route::get('/painel', AdminPanel::class)->name('painel');
    Route::get('/admin', fn () => redirect()->route('painel'))->name('admin');
    Route::get('/favoritos-avaliacoes', FavoritesReviewsPage::class)->name('favoritos');
});
