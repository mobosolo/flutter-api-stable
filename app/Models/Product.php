<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'image_url',
    ];

    /**
     * S'assurer que le prix est retourné comme un nombre décimal (float/string) et non une chaîne.
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
    ];
}