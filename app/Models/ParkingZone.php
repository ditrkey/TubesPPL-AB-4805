<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParkingZone extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['zone_id', 'name', 'status_condition', 'capacity', 'boundary'];

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }
}