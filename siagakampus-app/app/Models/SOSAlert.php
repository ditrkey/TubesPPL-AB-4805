<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SOSAlert extends Model
{
    use HasFactory;

    protected $table = 'sos_alerts';

    protected $fillable = [
        'user_id',
        'location',
        'latitude',
        'longitude',
        'status',
    ];

    public function setStatusAttribute(string $value): void
    {
        $statuses = ['active', 'dispatched', 'handled', 'pending'];
        $normalized = strtolower(trim($value));
        $this->attributes['status'] = in_array($normalized, $statuses, true) ? $normalized : 'pending';
    }

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fieldAssignments(): HasMany
    {
        return $this->hasMany(FieldAssignment::class, 'sos_alert_id');
    }
}
