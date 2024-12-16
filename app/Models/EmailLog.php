<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'email_sequence_email_id',
        'sequence_entry_id',
        'subject',
        'body',
    ];

    public function sequenceEntry()
    {
        return $this->belongsTo(SequenceEntry::class);
    }

    public function emailSequenceEmail()
    {
        return $this->belongsTo(EmailSequenceEmail::class);
    }
    
    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
    
    // add relationship between sequence entry and email log in both models
}
