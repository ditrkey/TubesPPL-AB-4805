<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FieldAssignment extends Model
{
    protected $table = 'field_assignments';

    protected $fillable = [
        'user_id',
        'report_id',
        'sos_alert_id',
        'inventory_id',
        'instruction',
        'status',
    ];

    public const STATUSES = [
        'pending',
        'in progress',
        'completed',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
