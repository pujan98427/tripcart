<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailSequenceEmail extends Model
{
    use HasFactory;

    protected $table = 'email_sequence_emails';

    protected $fillable = [
        'user_id',
        'agency_id',
        'type',
        'name',
        'subject',
        'body',
        'is_scheduled',
        'trigger',
        'trigger_timing',
        'trigger_duration',
        'trigger_unit',
        'is_active',
        'is_default',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function emailLog()
    {
        return $this->hasOne(EmailLog::class);
    }
}
