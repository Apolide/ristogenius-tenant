<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShoppingOrder extends Model
{
    protected $table = 'shopping_orders';

    protected $guarded = [];

    protected $casts = ['requester' => 'array', 'lines' => 'array'];

    public function documents(): HasMany
    {
        return $this->hasMany(ShoppingDocument::class, 'order_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(ShoppingSupplier::class, 'supplier_id');
    }
}
