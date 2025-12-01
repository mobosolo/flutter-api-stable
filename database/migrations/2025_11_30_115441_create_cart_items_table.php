<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute les migrations.
     */
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            
            // L'utilisateur qui possède l'article du panier
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Le produit ajouté au panier
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            
            // Quantité du produit
            $table->unsignedInteger('quantity')->default(1);
            
            // Contrainte pour s'assurer qu'un utilisateur n'a qu'une seule ligne par produit
            $table->unique(['user_id', 'product_id']);

            $table->timestamps();
        });
    }

    /**
     * Annule les migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};