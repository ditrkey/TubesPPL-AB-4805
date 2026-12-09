<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'item_name', 'category', 'quantity', 'condition_status', 'storage_location'
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function fieldAssignments()
    {
        return $this->hasMany(FieldAssignment::class);
    }
}