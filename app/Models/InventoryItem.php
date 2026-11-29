<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryItem extends Model
{
    protected $fillable = [
        'owner_id',
        'property_id',
        'name',
        'category',
        'quantity',
        'unit',
        'purchase_price',
        'purchased_at',
        'notes',
    ];

    protected $casts = [
        'purchased_at' => 'date',
        'purchase_price' => 'decimal:2',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}

