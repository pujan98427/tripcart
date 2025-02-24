<?php

namespace App\Jobs\Email;

use App\Models\ConsoleEventStatus;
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
        $lastProcessedSequenceEntryId = $this->getLastProcessedSequenceEntryId();
        $entries = $this->getSequenceEntriesToProcess($lastProcessedSequenceEntryId);
        // If no entries are found, exit early.
        if ($entries->isEmpty()) {
            return;
        }
        $maxEntryID=$entries->max('id');
        foreach ($entries as $entry) {
            $mailIntegration = EmailIntegration::select([
                'integration_type',
                'sender_name',
                'sender_email'
            ])->where('agency_id', $entry->agency_id)->first();
            if ($mailIntegration && $mailIntegration->integration_type == 'custom') {
                $email_used_percentage = 0;
            } else {
                $usages = agencyUsages($entry->agency_id);
                if (!isset($usages['email_used_percentage'])) {
                    $email_used_percentage = 0;
                } else {
                    $email_used_percentage = $usages['email_used_percentage'];
                }
            }
            if ($email_used_percentage < 100) {
                $carbonatedTime = Carbon::parse($entry->execute_at);
                if ($carbonatedTime->lte(now())) {
                    $maxEntryID = $entry->id;
                    ProcessExecuteEmailJob::dispatch($entry)->delay(now()->addMinutes(rand(2, 8)));
                } else {
                    ProcessExecuteEmailJob::dispatch($entry)->delay($entry->execute_at);
                }
                $entry->is_pending = 1;
                $entry->save();
            }
        }
        $this->updateConsoleEventStatus($maxEntryID??0);
    }

    /**
     * Get the ID of the last processed agency.
     *
     * @return int
     */
    private function getLastProcessedSequenceEntryId(): int
    {
        // Get the maximum SequenceEntry ID recorded in the ConsoleEventStatus for today's event.
        $eventStatus = ConsoleEventStatus::where([
            'event_flag' => 'sequence_entry',
            'event_date' => Carbon::now()->format('Y-m-d')
        ])->first();

        // If event exists, check if the ID should be reset.
        if ($eventStatus) {
            return $eventStatus->event_max_id === SequenceEntry::max('id') ? 0 : $eventStatus->event_max_id;
        }

        return 0; // Default to the beginning if no event record is found.
    }

    /**
     * Get agencies to process, based on the last processed agency ID.
     *
     * @param int $lastProcessedSequenceEntryId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getSequenceEntriesToProcess(int $lastProcessedSequenceEntryId)
    {
        return SequenceEntry::where('is_pending', 0)
            ->where('id', '>=', $lastProcessedSequenceEntryId)
            ->where('is_executed', 0)
            ->orderBy('execute_at','ASC')
            ->limit(30)
            ->get();
    }

    /**
     * Update the ConsoleEventStatus with the maximum agency ID processed.
     *
     * @param int $maxSequenceEntryId
     * @return void
     */
    private function updateConsoleEventStatus(int $maxSequenceEntryId)
    {
        ConsoleEventStatus::updateOrCreate(
            ['event_flag' => 'sequence_entry', 'event_date' => Carbon::now()->format('Y-m-d')],
            ['event_max_id' => $maxSequenceEntryId]
        );
    }
}
