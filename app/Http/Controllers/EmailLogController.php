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
        $emailLogsAll = $this->getAllEmailLogs(userAgency('id'), $filterValue, $dateTime);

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

    /*
    * For Admin
    */
    
    public function getAllEmailLogsForAdmin()
    {
        $filterValue = request()->input('search_email_log');
        $dateTime = request()->input('dateTime');
        $emailLogsAll = $this->getAllEmailLogs(null, $filterValue, $dateTime);

        return EmailLogResource::collection($emailLogsAll);
    }

    public function getAllEmailLogs($agencyId, $filterValue, $dateTime)
    {
        $startingDate = null;
        $endingDate = null;

        // Parse dateTime range if available
        if ($dateTime) {
            $startingDate = date('Y-m-d 00:00:00', strtotime($dateTime[0]));
            $endingDate = date('Y-m-d 23:59:59', strtotime($dateTime[1]));
        }
        
        $emailLogsAll = EmailLog::query()
            ->when($agencyId, function ($query) use ($agencyId) {
                $query->where('agency_id', $agencyId);
            })
            // Apply date range filter for created_at field
            ->when($startingDate && $endingDate, function ($query) use ($startingDate, $endingDate) {
                $query->whereBetween('created_at', [$startingDate, $endingDate]);
            })
            // Filter by email within JSON `customer_details` in the related sequenceEntry
            ->when($filterValue, function ($query) use ($filterValue) {
                $query->where(function($query) use($filterValue){
                    $query->where('subject', 'like','%' . $filterValue . '%')
                        ->orWhereHas('sequenceEntry', function ($query) use ($filterValue) {
                            $query->whereRaw(
                                "LOWER(JSON_UNQUOTE(JSON_EXTRACT(JSON_UNQUOTE(customer_details), '$.email'))) LIKE ?",
                                ['%' . strtolower($filterValue) . '%']
                            );
                        });
                });
            })
            // Apply status filter if provided
            ->when(request()->has('status'), function ($query) {
                $status = request()->input('status');
                switch ($status) {
                    case 'Sent':
                        return $query->whereHas('sequenceEntry', function ($query) {
                            $query->where('is_executed', true);
                        });
                    case 'Failed':
                        return $query->whereHas('sequenceEntry', function ($query) {
                            $query->where('is_executed', false)
                                ->where('execute_at', '<', now());
                        });
                    default:
                        return $query->whereHas('sequenceEntry', function ($query) {
                            $query->where(function ($query) {
                                $query->whereNull('executed_at')
                                    ->where('execute_at', '<', now());
                            })->orWhere('is_executed', true);
                        });
                }
            })
            ->orderBy('id', request()->input('sort_type'))
            ->paginate(10);

        return $emailLogsAll;
    }
}
