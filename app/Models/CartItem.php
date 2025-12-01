<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    /**
     * Relation avec le Produit.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relation avec l'Utilisateur.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor pour calculer le sous-total de l'article (prix * quantité)
     */
    public function getSubtotalAttribute(): float
    {
        // Assurez-vous que la relation produit est chargée avant de calculer
        if (!$this->relationLoaded('product')) {
             return 0.00;
        }
        return (float) $this->product->price * $this->quantity;
    }

    public function cartItems(): HasMany // <-- VÉRIFIEZ L'EXISTENCE DE CETTE MÉTHODE
    {
        return $this->hasMany(CartItem::class);
    }
    
    // Ajout de l'attribut 'subtotal' à l'objet JSON lors de la sérialisation
    protected $appends = ['subtotal'];
}