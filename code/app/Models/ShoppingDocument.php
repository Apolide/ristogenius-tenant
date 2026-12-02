<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShoppingDocument extends Model
{
    protected $table = 'shopping_documents';

    protected $guarded = [];

    protected $casts = ['receipt' => 'array'];

    public function canRetry(): bool
    {
        return in_array($this->email_status, ['pending', 'failed'], true)
            || ($this->email_status === 'sending' && $this->updated_at->lt(now()->subMinutes(15)));
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(ShoppingOrder::class, 'order_id');
    }
}
