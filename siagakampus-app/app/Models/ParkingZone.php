<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParkingZone extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['zone_id', 'name', 'status_condition', 'capacity', 'boundary'];

    public function setStatusConditionAttribute(string $value): void
    {
        $normalized = strtolower(trim($value));
        $this->attributes['status_condition'] = in_array($normalized, ['aman', 'siaga', 'tergenang'], true)
            ? $normalized
            : 'aman';
    }

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'status_condition' => 'string',
            'deleted_at' => 'datetime',
        ];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class, 'zone_id');
    }
}
