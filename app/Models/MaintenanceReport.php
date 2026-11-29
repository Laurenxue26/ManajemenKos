<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceReport extends Model
{
    protected $fillable = [
        'property_id',
        'room_id',
        'reporter_id',
        'category',
        'title',
        'description',
        'urgency',
        'status',
        'assigned_guard_id',
        'acknowledged_at',
        'picked_up_at',
        'completed_at',
        'inspection_notes',
        'owner_notes',
    ];

    protected $casts = [
        'acknowledged_at' => 'datetime',
        'picked_up_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function assignedGuard(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_guard_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(MaintenancePhoto::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ReportStatusHistory::class);
    }
}
