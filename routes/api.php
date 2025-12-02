<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController; // <-- NOUVEL IMPORT
use App\Http\Controllers\Api\CartController; // <-- NOUVEL IMPORT

// ===================================
// 1. ROUTES PUBLIQUES
// ===================================

// Authentification
// Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Produits : Affichage de la liste des produits (souvent public pour l'écran d'accueil)
Route::get('/products', [ProductController::class, 'index']); // <-- NOUVELLE ROUTE

// ===================================
// 2. ROUTES PROTÉGÉES (Nécessitent un token Sanctum)
// ===================================
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::prefix('cart')->controller(CartController::class)->group(function () {
        Route::get('/', 'index'); // Panier de l'utilisateur
        Route::post('/', 'store'); // Ajouter au panier de l'utilisateur
        Route::put('/{cart_item}', 'update'); // Mettre à jour le panier de l'utilisateur
        Route::delete('/{cart_item}', 'destroy'); // Vider le panier de l'utilisateur
        Route::post('/checkout', 'checkout'); // Paiement de l'utilisateur
    });
});