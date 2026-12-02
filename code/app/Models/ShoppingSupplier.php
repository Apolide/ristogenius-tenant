<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShoppingSupplier extends Model
{
    protected $table = 'shopping_suppliers';

    protected $guarded = [];

    protected $casts = ['active' => 'boolean', 'official' => 'boolean', 'departments' => 'array', 'schedule' => 'array'];

    public function products(): HasMany
    {
        return $this->hasMany(ShoppingProduct::class, 'supplier_id');
    }
}
