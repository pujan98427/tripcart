<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Agency;
use App\Models\EmailNotifierStatus;
use App\Notifications\UsageNotification;

class SendUsagesNotifications extends Command
{
    protected $signature = 'send:usages-notifications';
    protected $description = 'Send notifications for agencies based on their storage, email, and team usages';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $emailThreshold = config('travel-sass.notify_on_email_usages_percentage');
        $storageThreshold = config('travel-sass.notify_on_storage_usages_percentage');
        $teamThreshold = config('travel-sass.notify_on_team_usages_percentage');

        // Get all agencies
<<<<<<< HEAD
        $agencies = Agency::with(['user', 'mailStatus'=>function($query){
            $query->whereIn('flag',['email_usages', 'storage_usages', 'team_usages']);
        }])->get();
=======
        $agencies = Agency::with(['user', 'mailStatus'])->limit(1)->get();
>>>>>>> c05bad417 (conflict merged)
        foreach ($agencies as $agency) {
            $usages = agencyUsages($agency->id);
            // Check usage conditions and notify accordingly
            $this->checkAndSendNotification($agency, $usages, $emailThreshold, 'email_usages', $usages['email_used_percentage']);
            $this->checkAndSendNotification($agency, $usages, $storageThreshold, 'storage_usages', $usages['storage_used_percentage']);
<<<<<<< HEAD
            // $this->checkAndSendNotification($agency, $usages, $teamThreshold, 'team_usages', $usages['team_used_percentage']);
=======
            // $this->checkAndSendNotification($agency, $usages, $teamThreshold, 'team', $usages['team_used_percentage']);
>>>>>>> c05bad417 (conflict merged)
        }

        $this->info('Usages notifications sent successfully.');
    }

    /**
     * Check usage against a threshold and send a notification if it exceeds
     *
     * @param Agency $agency
     * @param array $usages
     * @param float $threshold
     * @param string $usageType
     * @param float $currentUsage
     */
    protected function checkAndSendNotification($agency, $usages, $threshold, $usageType, $currentUsage)
    {
        $mailSendingStatus = true;
        if ($agency->mailStatus && $agency->mailStatus->isNotEmpty()) {
            $flags = collect($agency->mailStatus)->pluck('flag')->toArray();
            $mailSendingStatus = !in_array($usageType, $flags);
        }
        if ($mailSendingStatus && $currentUsage >= $threshold) {
            $agency->user->notify(
                new UsageNotification($agency, $usageType, $usages, $threshold, $currentUsage)
            );
            EmailNotifierStatus::create([
                'agency_id'=>$agency->id,
                'flag'=>$usageType,
                'count'=>1
            ]);
        }
    }
}
