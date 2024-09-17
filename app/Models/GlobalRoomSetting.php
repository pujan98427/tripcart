<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlobalRoomSetting extends Model
{
    use HasFactory;
    protected $fillable = ['agency_id', 'status'];
}
