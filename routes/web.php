<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CommercialController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\FinancialController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\CatalogController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

/*
 * PARTE PÚBLICA DEL SERVICIO
 */

/* Rutas a Home, Contact, About Us y Catalogo */

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/catalog', [CatalogController::class, 'index'])->name('properties');
Route::get('/catalog/{property}', [CatalogController::class, 'show'])->name('properties.show');

// Limitaciones para usuarios ya registrados o logueados
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    // Registro
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

/*
 * PARTE PRIVADA DEL SERVICIO
 */

Route::middleware('auth')->group(function () {

    // Cerrar sesión
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Perfil (común a todos los roles)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('role:client')->prefix('client')->name('client.')->group(function () {
        Route::get('/favorites', [FavoritesController::class, 'index'])->name('favorites');
        Route::post('/favorites/{property}', [FavoritesController::class, 'store'])->name('favorites.store');
        Route::delete('/favorites/{property}', [FavoritesController::class, 'destroy'])->name('favorites.destroy');

        Route::get('/visits', [VisitController::class, 'index'])->name('visits');
        Route::post('/properties/{property}/visits', [VisitController::class, 'store'])->name('visits.store');
        Route::delete('/visits/{visit}', [VisitController::class, 'destroy'])->name('visits.destroy');

        Route::post('/properties/{property}/sales', [SaleController::class, 'store'])->name('sales.store');    });

    Route::middleware('role:client,commercial')->group(function () {
        Route::patch('/visits/{visit}', [VisitController::class, 'update'])->name('visits.update');
    });
});




