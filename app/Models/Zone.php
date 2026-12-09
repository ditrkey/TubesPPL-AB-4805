<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Zone extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'description', 'risk_level', 'boundary'];

    public function parkingZones()
    {
        return $this->hasMany(ParkingZone::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}