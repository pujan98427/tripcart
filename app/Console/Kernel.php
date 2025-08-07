<?php

namespace App\Console;

use App\Jobs\Email\DuePaymentReminderJob;
use App\Jobs\Email\ProcessSequenceEntriesExecutionJob;
use App\Jobs\ExpireClientRememberToken;
use App\Jobs\Email\UpdatePaymentStatusJob;
use App\Jobs\Email\SendIncompletePaymentEmailsJob;
use App\Jobs\GenerateSitemap;
use App\Jobs\ProcessFactoryTripJob;
use App\Jobs\UpdateCurrencyExchangeRate;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('app:execute-webhooks')->everyFifteenSeconds()->withoutOverlapping();
        $schedule->job(new ProcessFactoryTripJob)->timezone('Asia/Kathmandu')->dailyAt('01:00')->withoutOverlapping();
        $schedule->job(new DuePaymentReminderJob)->everyTenMinutes()->withoutOverlapping();
        $schedule->job(new ProcessSequenceEntriesExecutionJob)->everyThirtySeconds()->withoutOverlapping();
        $schedule->job(new GenerateSitemap)->timezone('Asia/Kathmandu')->everyTwoMinutes()->withoutOverlapping();
        $schedule->job(new UpdatePaymentStatusJob)->timezone('Asia/Kathmandu')->everyFifteenMinutes()->withoutOverlapping();
        $schedule->job(new SendIncompletePaymentEmailsJob)->timezone('Asia/Kathmandu')->everyThirtyMinutes()->withoutOverlapping();
        // $schedule->command('send:trial-notifications')->dailyAt('01:00');
        $schedule->command('send:usages-notifications')->dailyAt('01:30');
        $schedule->job(new ExpireClientRememberToken)->everyTenMinutes()->withoutOverlapping();
        // $schedule->command('reviews:sync')->dailyAt('06:00');
        $schedule->job(new UpdateCurrencyExchangeRate())->timezone('Asia/Kathmandu')->dailyAt('05:00');
        $schedule->command('app:sync-review-rating-for-tripadvisor')->everyTwoMinutes()->withoutOverlapping();
        $schedule->command('app:sync-review-rating-for-google')->everyTwoMinutes()->withoutOverlapping();
        $schedule->command('app:sync-review-rating-for-trustpilot')->everyTwoMinutes()->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
