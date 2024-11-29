<?php

namespace App\Console\Commands;

use App\Models\Agency;
use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Notifications\TrialNotification;

class SendTrialNotifications extends Command
{
    protected $signature = 'send:trial-notifications';
    protected $description = 'Send notifications for trial users based on their trial period';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $today = Carbon::now();

        // Notify 1 week before trial ends
        $sevenDaysLater = $today->copy()->addDays(7);
        $oneWeekBefore = Agency::with(['user', 'subscriptions' => function ($query) {
            $query->latest('expires_at');
        }])
        ->whereDate('trial_ends_at', $sevenDaysLater)
        ->get();

        foreach ($oneWeekBefore as $agency) {
            $mailSendingStatus = true;

            if ($agency->subscriptions->isNotEmpty()) {
                $latestSubscription = $agency->subscriptions->first();
                // Compare dates without considering time
                $mailSendingStatus = Carbon::parse($latestSubscription->expires_at)->startOfDay()->lte($sevenDaysLater->copy()->startOfDay()) 
                    || Carbon::parse($latestSubscription->expires_at)->isSameDay($sevenDaysLater);
            }

            if ($mailSendingStatus) {
                $agency->user->notify(new TrialNotification($agency, '1_week'));
            }
        }



        // Notify on the same day the trial ends
        $onTheDay = Agency::with([
            'user',
            'subscriptions' => function ($query) {
                $query->latest('expires_at');
            }
        ])->whereDate('trial_ends_at', $today->copy())->get();
        
        foreach ($onTheDay as $agency) {
            $mailSendingStatus = true; 
            if ($agency->subscriptions->isNotEmpty()) {
                $latestSubscription = $agency->subscriptions->first();
                // Compare dates without considering time
                $mailSendingStatus = Carbon::parse($latestSubscription->expires_at)->startOfDay()->eq($today->copy()->startOfDay());
            }
            if ($mailSendingStatus) {
                $agency->user->notify(new TrialNotification($agency, 'same_day'));
            }
        }        
        

        // Notify the day after trial ends
        $yesterday = $today->copy()->subDay();
        $oneDayAfter = Agency::with([
            'user',
            'subscriptions' => function ($query) {
                $query->latest('expires_at');
            }
        ])->whereDate('trial_ends_at', $yesterday)->get();

        foreach ($oneDayAfter as $agency) {
            $mailSendingStatus = true;
            if ($agency->subscriptions->isNotEmpty()) {
                $latestSubscription = $agency->subscriptions->first();
                // Compare dates without considering time
                $mailSendingStatus = Carbon::parse($latestSubscription->expires_at)->startOfDay()->eq($yesterday->startOfDay());
            }
            if ($mailSendingStatus) {
                $agency->user->notify(new TrialNotification($agency, 'expired'));
            }
        }

        $this->info('Trial notifications sent successfully.');
    }
}
