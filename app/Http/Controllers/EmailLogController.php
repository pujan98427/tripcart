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

        // Retrieve filter values
        $filterValue = request()->input('search_email_log');
        $dateTime = request()->input('dateTime');
    
        $startingDate = null;
        $endingDate = null;
    
        // Parse dateTime range if available
        if ($dateTime) {
            $startingDate = date('Y-m-d H:i:s', strtotime($dateTime[0]));
            $endingDate = date('Y-m-d H:i:s', strtotime($dateTime[1]));
        }

        $emailLogsAll =  EmailLog::query()
            ->where(function ($query) use ($filterValue, $startingDate, $endingDate) {
                // Filter by subject and created_at dates
                $query->when($filterValue, function ($query) use ($filterValue) {
                    $query->where('subject', 'like', '%' . $filterValue . '%');
                })->when($startingDate && $endingDate, function ($query) use ($startingDate, $endingDate) {
                    $query->whereBetween('created_at', [$startingDate, $endingDate]);
                });
            })
                // Filter by email within JSON `customer_details` in the related sequenceEntry
            ->when($filterValue, function ($query) use($filterValue) {
                $query->whereHas('sequenceEntry', function ($query) use ($filterValue) {
                    \Log::info($filterValue);
                    $query->whereRaw(
                        "JSON_UNQUOTE(JSON_EXTRACT(customer_details, '$.email')) LIKE ?",
                        ['%' . $filterValue . '%']
                    );
                });
            })
            ->when(request()->has('status'), function ($query) {
                $status = request()->input('status');
                if ($status == 'Sent') {
                    return $query->whereHas('sequenceEntry', function ($query) {
                        $query->where('is_executed', true);
                    });
                } elseif ($status == 'Failed') {
                    return $query->whereHas('sequenceEntry', function ($query) {
                        $query->where('is_executed', false)
                            ->where('execute_at', '<', now());
                    });
                } else{
                    return $query->whereHas('sequenceEntry', function ($query) {
                        $query->where(function ($query) {
                            $query->where('executed_at', null)
                                ->where('execute_at', '<', now());
                        })->orWhere('is_executed', true);
                    });
                }
            })
            ->orderBy('id', request()->input('sort_type'))
            ->paginate(10);

        return EmailLogResource::collection($emailLogsAll);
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
