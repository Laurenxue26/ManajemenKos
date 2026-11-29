<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportStatusHistory extends Model
{
    protected $fillable = [
        'maintenance_report_id',
        'changed_by',
        'old_status',
        'new_status',
        'notes',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(
            MaintenanceReport::class,
            'maintenance_report_id'
        );
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
