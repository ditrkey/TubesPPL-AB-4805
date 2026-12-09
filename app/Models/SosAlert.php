<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SosAlert extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'location', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fieldAssignment()
    {
        return $this->hasOne(FieldAssignment::class);
    }
}