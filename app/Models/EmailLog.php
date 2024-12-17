<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Routing\Pipeline;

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

    public static function filteredEmailLogList()
    {
        $emailLogs = (new EmailLog())->getAllEmailLog()->where("agency_id", userAgency('id'));
        return app(Pipeline::class)
            ->send($emailLogs)
            ->through([
                \App\QueryFilters\SearchEmailLog::class,
                \App\QueryFilters\SortBy::class,
            ])
            ->thenReturn()->paginate(request()->input('perpage', 10));
    }

    public function getAllEmailLog()
    {
        return EmailLog::with(['sequenceEntry' => function ($query) {
            $query->where(function ($query) {
                $query->where('executed_at', null)
                    ->where('execute_at', '<', now());
            })->orWhere('is_executed', true);
        }]);
    }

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
