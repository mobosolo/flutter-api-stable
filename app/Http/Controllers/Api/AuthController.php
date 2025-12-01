<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; // Importer le modèle User
use Illuminate\Support\Facades\Hash; // Pour hasher le mot de passe
use Illuminate\Support\Facades\Auth; // Pour l'authentification

class AuthController extends Controller
{
    /**
     * Gère l'inscription d'un nouvel utilisateur.
     */
    public function register(Request $request)
    {
        // 1. Validation des données
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Création de l'utilisateur
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 3. Création du token d'accès avec Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        // 4. Réponse
        return response()->json([
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 201); // Code 201 pour Créé
    }

    /**
     * Gère la connexion d'un utilisateur existant.
     */
    public function login(Request $request)
    {
        // 1. Validation des données
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // 2. Tenter l'authentification
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect.'
            ], 401); // Code 401 pour Non autorisé
        }

        // 3. Récupérer l'utilisateur authentifié
        $user = User::where('email', $request->email)->firstOrFail();

        // 4. Créer un nouveau token pour cet utilisateur
        // *Optionnel : Supprimer les anciens tokens si vous voulez un seul token actif à la fois
        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        // 5. Réponse
        return response()->json([
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    /**
     * Gère la déconnexion (révoque le token actuel).
     */
    public function logout(Request $request)
    {
        // Révoquer le token actuel de l'utilisateur
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie.'
        ]);
    }
}