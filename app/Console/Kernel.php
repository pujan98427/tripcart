<?php

namespace App\Console;

use App\Jobs\Email\ProcessSequenceEntriesExecutionJob;
use App\Jobs\GenerateSitemap;
use App\Jobs\ProcessFactoryTripJob;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
        $schedule->job(new ProcessFactoryTripJob)->timezone('Asia/Kathmandu')->dailyAt('01:00')->withoutOverlapping();
        $schedule->job(new ProcessSequenceEntriesExecutionJob)->everyMinute()->withoutOverlapping();
        $schedule->job(new GenerateSitemap)->timezone('Asia/Kathmandu')->dailyAt('01:00')->withoutOverlapping();
        $schedule->command('cache:vite-assets')->timezone('Asia/Kathmandu')->dailyAt('01:00')->withoutOverlapping();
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
