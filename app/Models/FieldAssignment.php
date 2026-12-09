<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'report_id', 'sos_alert_id', 'inventory_id', 'instruction', 'status'
    ];

    public function petugas()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    public function sosAlert()
    {
        return $this->belongsTo(SosAlert::class);
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }
}