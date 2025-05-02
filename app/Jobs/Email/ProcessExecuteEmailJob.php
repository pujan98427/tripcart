<?php

namespace App\Jobs\Email;

use App\Models\SequenceEntry;
use App\Services\Email\EmailTemplateFormattingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessExecuteEmailJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        public SequenceEntry $entry
    ) {
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        EmailTemplateFormattingService::sendFormattedEmail(
            $this->entry
        );

        $this->entry->executed_at = now();
        $this->entry->is_pending = 0;
        $this->entry->is_executed = 1;
        $this->entry->save();
    }

    public function failed()
    {
        $this->entry->is_pending = 0;
        $this->entry->save();
    }

    public function uniqueId()
    {
        return $this->entry->id;
    }
}
