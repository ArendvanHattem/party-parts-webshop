<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Product Model
 * 
 * Beheert alle productgegevens voor de PartyParts webshop.
 * Eloquent model voor de 'products' tabel.
 * 
 * @package App\Models
 * @author Arend van Hattem
 * @date 05-01-2026
 */
class Product extends Model
{
    /**
     * De velden die mass-assignable zijn.
     * 
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'description',
        'image_url',
        'max_stock',
        'current_stock',
        'status',
        'seizoen',
        'price_per_day',
    ];
}