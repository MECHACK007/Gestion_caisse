<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

// 1. Page d'accueil
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// 2. Routes d'authentification (Visiteurs uniquement)
Route::middleware('guest')->group(function () {
    // CORRECTION : On utilise 'create' pour afficher le formulaire et 'store' pour traiter la connexion
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

// 3. Routes protégées (Utilisateurs connectés)
Route::middleware('auth')->group(function () {

    // Déconnexion (Généralement 'destroy' dans AuthenticatedSessionController)
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard / Catalogue
    Route::get('/dashboard', [ProductController::class, 'index'])->name('dashboard');

    // Panier et révision
    Route::get('/cart-review', [ProductController::class, 'cartReview'])->name('cart.review');

    // Traitement du checkout
    Route::post('/checkout/process', [CheckoutController::class, 'processCheckout'])->name('checkout.process');
    Route::post('/checkout/cancel', [CheckoutController::class, 'cancelSale'])->name('checkout.cancel');

    // Facture et rapports
    Route::get('/invoice', [ProductController::class, 'invoice'])->name('invoice');
    Route::get('/reports/daily', [ProductController::class, 'dailyReports'])->name('reports.daily');

    // API Stats
    Route::get('/api/daily-sales', [CheckoutController::class, 'getDailySales'])->name('api.daily-sales');
});

// 4. API avancée
Route::prefix('api')->middleware('auth')->group(function() {
    Route::get('/products/{id}/stock', [ProductController::class, 'getStock']);
    Route::get('/sales/period', [CheckoutController::class, 'getSalesByPeriod']);
    Route::get('/sales/{id}', [CheckoutController::class, 'getSaleDetails']);
    Route::post('/sales/{id}/cancel', [CheckoutController::class, 'cancelSale']);
});
