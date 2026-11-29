<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'property_id',
        'room_number',
        'floor',
        'rent_price',
        'status',
    ];

    protected $casts = [
        'rent_price' => 'decimal:2',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function occupancies(): HasMany
    {
        return $this->hasMany(RoomOccupancy::class);
    }

    public function activeOccupancy()
    {
        return $this->hasOne(RoomOccupancy::class)
            ->where('status', 'active');
    }

    public function qrCode()
    {
        return $this->hasOne(RoomQrCode::class);
    }
}
