<?php

namespace App\Jobs;

use App\Models\Agency;
use App\Notifications\DomainCheckFailedNotification;
use App\Notifications\DomainLiveNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class CheckDomainStatus implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $agency;
    public $domain;
    public $retries;
    /**
     * Create a new job instance.
     */
    public function __construct(Agency $agency, $domain, $retries = 0)
    {
        $this->agency = $agency;
        $this->domain = $domain;
        $this->retries = $retries;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $isLive = $this->checkIfDomainIsLive($this->domain);

        if ($isLive) {
            // Send email notification to the user
            Notification::send($this->agency->user, new DomainLiveNotification($this->domain));
        } else {
            // Retry after 15 minutes if not live
            if ($this->retries < 3) { // Limit retries to prevent endless loops
                self::dispatch($this->agency, $this->domain, $this->retries + 1)->delay(now()->addMinutes(15));
            } else {
                // Notify user of failure if retries are exhausted
                Notification::send($this->agency->user, new DomainCheckFailedNotification($this->domain));
            }
        }
    }

    /**
     * Function to check if the domain is live using cURL
     *
     * @param string $domain
     * @return bool
     */
    private function checkIfDomainIsLive($domain)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $domain);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
        $response = curl_exec($ch);

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // A successful response is considered "live"
        if ($httpCode >= 200 && $httpCode < 400) {
            $tagToCheck = '<div id="main ">';
            if (strpos($response, $tagToCheck) !== false) {
                return true;
            }else {
                return false;
            }
        }else{
            return false;
        }
    }
}
