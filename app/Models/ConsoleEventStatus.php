<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsoleEventStatus extends Model
{
    use HasFactory;

    protected $fillable = ['event_flag', 'event_max_id', 'event_date'];
    public $timestamps = false;
}
