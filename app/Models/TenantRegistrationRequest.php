<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantRegistrationRequest extends Model
{
    protected $fillable = [
        'property_id',
        'room_id',
        'name',
        'email',
        'phone',
        'password',
        'requested_check_in',
        'status',
        'reviewed_by',
        'reviewed_at',
        'owner_notes',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'requested_check_in' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
