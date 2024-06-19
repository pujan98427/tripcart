<?php

namespace App\Jobs;

use App\Services\SendInBlueService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessSendInBlueJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public mixed  $listId,
        public string $email,
        public string $firstName,
        public string $lastName
    )
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (is_numeric($this->listId)) {
            $sendInBlue = new SendInBlueService($this->listId);
            $sendInBlue->add($this->email, $this->firstName, $this->lastName);
        }
    }
}
