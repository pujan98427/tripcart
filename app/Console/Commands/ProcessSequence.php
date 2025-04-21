<?php

namespace App\Console\Commands;

use App\Models\SequenceEntry;
use App\Services\Email\EmailTemplateFormattingService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ProcessSequence extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sequence:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process the backlog sequence';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $startOfMarch = Carbon::now()->startOfMonth()->subMonths(Carbon::now()->month - 3);
        $now = Carbon::now();

        $entries = SequenceEntry::where('execute_at', '<=', $now)
            ->where('is_executed', false)
            ->whereBetween('execute_at', [$startOfMarch, $now])
            ->orderBy('execute_at')
            ->get();

        foreach ($entries as $entry) {
            try {
                EmailTemplateFormattingService::sendFormattedEmail(
                    $entry
                );
                $entry->executed_at = now();
                $entry->is_pending = 0;
                $entry->is_executed = 1;
                $entry->save();
                sleep(10);
            } catch (\Throwable $th) {
                \Log::error($th);
            }
        }
    }
}
