<?php

namespace App\Http\Controllers;

use App\Http\Resources\Email\EmailLogResource;
use App\Jobs\Email\ProcessExecuteEmailJob;
use App\Models\EmailLog;
use App\Models\SequenceEntry;
use Illuminate\Support\Facades\Crypt;

class EmailLogController extends Controller
{
    public function index()
    {
        return EmailLogResource::collection(EmailLog::filteredEmailLogList());
    }

    public function resendEmail($identifier)
    {
        // Need to update this
        $emailLog = EmailLog::where('id', Crypt::decryptString($identifier))->first();

        if(!$emailLog){
            return response()->json(['message' => 'Email log not found'], 404);
        }

        try{
            $sequenceEntry = SequenceEntry::where('id', $emailLog->sequence_entry_id)->first();
            ProcessExecuteEmailJob::dispatch($sequenceEntry);
            return response()->json(['message' => 'Email sent successfully'], 200);
        } catch (\Exception $e) {
            \Log::info($e->getMessage());
            return response()->json(['message' => 'Failed to send email'], 500);
        }
        
    }
}
