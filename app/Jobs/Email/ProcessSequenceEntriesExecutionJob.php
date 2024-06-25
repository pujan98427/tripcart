<?php

namespace App\Jobs\Email;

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
            ->where('agency_id', auth()->user()->agency_id)
            ->where('is_executed', 0)
            ->get();

        foreach ($entries as $entry) {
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
