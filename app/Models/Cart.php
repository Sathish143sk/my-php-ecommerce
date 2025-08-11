<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\PublicUser;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'price',
    ];

    // Relationship: each cart item belongs to a product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relationship: each cart item belongs to a user
    public function user()
    {
        return $this->belongsTo(PublicUser::class);
    }
}
