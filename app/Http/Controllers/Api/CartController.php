<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth; // <-- AJOUT CRUCIAL 1: Pour vérifier l'utilisateur
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    /**
     * Affiche le contenu du panier de l'utilisateur authentifié et calcule le total.
     */
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        // Récupère les articles du panier en chargeant les détails du produit
        $cartItems = CartItem::with('product')
                            ->where('user_id', $userId)
                            ->get();

        // Calcule le total général du panier
        $total = $cartItems->sum(function ($item) {
            // Utilise l'accessor subtotal, qui fonctionne déjà pour index()
            return $item->subtotal;
        });

        return response()->json([
            'status' => 'success',
            'cart_items' => $cartItems,
            'cart_total' => round($total, 2)
        ]);
    }

    /**
     * Ajoute un produit au panier ou incrémente sa quantité.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $userId = $request->user()->id;
        $productId = $request->input('product_id');
        $quantityToAdd = $request->input('quantity', 1);

        // Tente de trouver l'article existant
        $cartItem = CartItem::where('user_id', $userId)
                            ->where('product_id', $productId)
                            ->first();

        if ($cartItem) {
            // L'article existe : incrémente la quantité
            $cartItem->quantity += $quantityToAdd;
            $cartItem->save();
            $message = 'Quantité mise à jour dans le panier.';
        } else {
            // L'article n'existe pas : le crée
            $cartItem = CartItem::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantityToAdd,
            ]);
            $message = 'Produit ajouté au panier.';
        }

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'cart_item' => $cartItem->load('product')
        ], 201);
    }

    /**
     * Met à jour la quantité d'un article spécifique dans le panier.
     * PUT /api/cart/{cart_item}
     */
    public function update(Request $request, CartItem $cartItem)
    {
        // 1. Vérification d'autorisation (s'assurer que l'utilisateur est le propriétaire de cet article)
        if ($cartItem->user_id !== Auth::id()) {
            return response()->json(['status' => 'error', 'message' => 'Non autorisé.'], 403);
        }

        try {
            $validated = $request->validate([
                'quantity' => 'required|integer|min:1',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
        
        $newQuantity = $validated['quantity'];

        // 2. Mettre à jour la quantité
        $cartItem->quantity = $newQuantity;
        $cartItem->save();

        // 3. Renvoyer une réponse de succès (200 OK est attendu par Flutter)
        return response()->json([
            'status' => 'success',
            'message' => 'Quantité du panier mise à jour avec succès.',
            'item' => $cartItem->load('product'),
        ], 200);
    }

    /**
     * Supprime un article du panier.
     * DELETE /api/cart/{cart_item}
     */
    public function destroy(CartItem $cartItem)
    {
        // 1. Vérification d'autorisation
        if ($cartItem->user_id !== Auth::id()) {
            return response()->json(['status' => 'error', 'message' => 'Non autorisé.'], 403);
        }

        // 2. Supprimer l'article
        $cartItem->delete();

        // 3. Renvoyer une réponse 204 No Content (attendue par Flutter)
        return response()->json(null, 204);
    }

    /**
     * Simule le processus de paiement et vide le panier.
     */
    public function checkout(Request $request)
    {
        $userId = $request->user()->id;

        // Étape 1 : Récupérer les articles en FORCANT le chargement du 'product'
        $cartItems = CartItem::with('product') 
                            ->where('user_id', $userId)
                            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Le panier est vide. Impossible de procéder au paiement.'
            ], 400);
        }

        // Étape 2 : Calculer le total final avec une logique explicite
        $finalTotal = $cartItems->sum(fn ($item) => (float)$item->product->price * $item->quantity);

        // Démarrer la transaction
        DB::beginTransaction();
        try {
            // Étape 3 : Simuler le paiement 
            Log::info("Paiement simulé réussi pour l'utilisateur $userId. Total: $finalTotal.");

            // Étape 4 : Vider le panier
            CartItem::where('user_id', $userId)->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Paiement de " . round($finalTotal, 2) . " simulé avec succès! Le panier a été vidé.",
                'total_paid' => round($finalTotal, 2)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Échec du paiement pour l'utilisateur $userId: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Une erreur est survenue lors de la simulation du paiement.'
            ], 500);
        }
    }
}