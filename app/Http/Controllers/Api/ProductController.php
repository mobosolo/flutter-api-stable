<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Affiche une liste de tous les produits.
     */
    public function index()
    {
        // Récupère tous les produits de la base de données
        $products = Product::all();

        // Retourne la collection de produits au format JSON
        return response()->json([
            'status' => 'success',
            'products' => $products,
        ]);
    }

    // Vous ajouterez ici les méthodes pour gérer la création/modification/suppression plus tard
}