<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenancePhoto extends Model
{
    protected $fillable = [
        'maintenance_report_id',
        'uploaded_by',
        'photo_type',
        'photo_path',
        'description',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(
            MaintenanceReport::class,
            'maintenance_report_id'
        );
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
