<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    public function createdByUser(): object
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedByUser(): object
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedByUser(): object
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
