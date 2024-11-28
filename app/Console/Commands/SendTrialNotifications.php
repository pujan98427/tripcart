<?php

namespace App\Console\Commands;

use App\Models\Agency;
use Illuminate\Console\Command;
use App\Models\User;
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
        // $oneWeekBefore = Agency::with('user')->whereDate('trial_ends_at', $today->addDays(7))->get();
        // foreach ($oneWeekBefore as $agency) {
        //     $agency->user->notify(new TrialNotification($agency, '1_week'));
        // }

        // Notify on the same day the trial ends
        // $onTheDay = User::whereDate('trial_ends_at', $today)->get();
        $onTheDay = Agency::with('user')->limit(1)->get();
        foreach ($onTheDay as $agency) {
            $agency->user->notify(new TrialNotification($agency, 'same_day'));
        }

        // // Notify the day after trial ends
        // $oneDayAfter = User::whereDate('trial_ends_at', $today->subDays(1))->get();
        // foreach ($oneDayAfter as $agency) {
        //     $agency->user->notify(new TrialNotification($agency, 'expired'));
        // }

        $this->info('Trial notifications sent successfully.');
    }
}
