<?php

namespace App\Jobs\Email;

use App\Models\EmailIntegration;
use App\Models\SequenceEntry;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessSequenceEntriesExecutionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $entries = SequenceEntry::where('is_pending', 0)
            ->where('is_executed', 0)
            ->get();

        foreach ($entries as $entry) {
            $mailIntegration = EmailIntegration::select([
                'integration_type', 'sender_name', 'sender_email'
            ])->where('agency_id', $entry->agency_id)->first();
            if ($mailIntegration && $mailIntegration->integration_type == 'other'){
                $email_used_percentage=0;
            }else{
                $usages = agencyUsages($entry->agency_id);
                $email_used_percentage = $usages['email_used_percentage'];
            }
            if ($email_used_percentage < 100) {
                $carbonatedTime = Carbon::parse($entry->execute_at);
                if ($carbonatedTime->lte(now())) {
                    ProcessExecuteEmailJob::dispatch($entry)->delay(now()->addMinutes(rand(2, 8)));
                } else {
                    ProcessExecuteEmailJob::dispatch($entry)->delay($entry->execute_at);
                }
                $entry->is_pending = 1;
                $entry->save();
            }
        }
    }
}
