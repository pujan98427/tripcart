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
        $this->sendNotificationsForCondition(
            $today->copy()->addDays(7),
            '1_week'
        );

        // Notify on the day trial ends
        $this->sendNotificationsForCondition(
            $today->copy(),
            'same_day'
        );

        // Notify the day after trial ends
        $this->sendNotificationsForCondition(
            $today->copy()->subDay(),
            'expired'
        );

        $deletionDaysAfterTrial = config('travel-sass.website_deletion_days_after_trial_expired');
        // Notify a day before website deletion
        $this->sendNotificationsForWebsiteDeletion(
            $today->copy()->addDays($deletionDaysAfterTrial - 1), // A day before deletion
            'deletion_warning'
        );

        // Notify 7 day before website deletion
        $this->sendNotificationsForWebsiteDeletion(
            $today->copy()->addDays($deletionDaysAfterTrial - 7), // 7 day before deletion
            '7_day_deletion_warning'
        );

        $this->info('Trial notifications sent successfully.');
    }

    /**
     * Send notifications based on a specific trial date condition
     *
     * @param Carbon $date
     * @param string $notificationType
     */
    protected function sendNotificationsForCondition(Carbon $date, string $notificationType)
    {
        $agencies = $this->getAgenciesByTrialEndDate($date);

        foreach ($agencies as $agency) {
            if ($this->shouldSendNotification($agency, $date)) {
                $agency->user->notify(new TrialNotification($agency, $notificationType));
            }
        }
    }

    /**
     * Send notifications for websites scheduled for deletion
     *
     * @param Carbon $date
     * @param string $notificationType
     */
    protected function sendNotificationsForWebsiteDeletion(Carbon $date, string $notificationType)
    {
        $agencies = $this->getAgenciesScheduledForDeletion($date);

        foreach ($agencies as $agency) {
            $agency->user->notify(new TrialNotification($agency, $notificationType));
        }
    }

    /**
     * Retrieve agencies by trial end date
     *
     * @param Carbon $date
     * @return \Illuminate\Database\Eloquent\Collection
     */
    protected function getAgenciesByTrialEndDate(Carbon $date)
    {
        return Agency::with([
            'user',
            'subscriptions' => function ($query) {
                $query->latest('expires_at');
            }
        ])->whereDate('trial_ends_at', $date->copy())->get();
    }

    /**
     * Retrieve agencies scheduled for deletion
     *
     * @param Carbon $date
     * @return \Illuminate\Database\Eloquent\Collection
     */
    protected function getAgenciesScheduledForDeletion(Carbon $date)
    {
        return Agency::with('user')
            ->whereDate('trial_ends_at', $date->copy())
            ->get();
    }

    /**
     * Determine if a notification should be sent to the agency
     *
     * @param Agency $agency
     * @param Carbon $date
     * @return bool
     */
    protected function shouldSendNotification(Agency $agency, Carbon $date)
    {
        if ($agency->subscriptions->isNotEmpty()) {
            $latestSubscription = $agency->subscriptions->first();
            return Carbon::parse($latestSubscription->expires_at)
                ->startOfDay()
                ->eq($date->startOfDay());
        }

        return true;
    }
}
