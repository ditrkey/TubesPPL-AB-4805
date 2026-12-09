<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryUsage extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_id',
        'inventory_item_id',
        'user_id',
        'nama',
        'nim',
        'jumlah_diambil',
        'alasan',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_diambil' => 'integer',
        ];
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
