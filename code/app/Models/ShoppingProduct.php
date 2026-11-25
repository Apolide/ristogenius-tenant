<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShoppingProduct extends Model
{
    protected $table = 'shopping_products';

    protected $guarded = [];

    protected $casts = [
        'active' => 'boolean',
        'price' => 'decimal:4',
        'vat' => 'decimal:2',
        'pack_quantity' => 'decimal:3',
        'minimum_order_quantity' => 'integer',
        'stock_quantity' => 'integer',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(ShoppingSupplier::class, 'supplier_id');
    }

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(DigitalMenuIngredient::class, 'ingredient_id');
    }
}
