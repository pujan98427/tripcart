<?php

namespace App\Console\Commands;

use App\Models\Agency;
use App\Models\ConsoleEventStatus;
use App\Services\Redis\RedisService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class SitePasswordCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:site-password-cache {agency_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cache site passwords for agencies in Redis';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $redisService = new RedisService();
        $agencyId = $this->argument('agency_id');

        if ($agencyId) {
            $this->processSingleAgency($agencyId, $redisService);
        } else {
            $this->processAllAgencies($redisService);
        }
    }

    /**
     * Process a single agency by ID.
     *
     * @param int $agencyId
     * @param RedisService $redisService
     */
    private function processSingleAgency(int $agencyId, RedisService $redisService)
    {
        $agency = Agency::find($agencyId);

        if ($agency && $agency->site_password) {
            $hashedPassword = Hash::make($agency->site_password);
            $redisService->set('site_password_' . $agency->site_password, $hashedPassword);
            $this->info(json_encode(["agency password for $agency->id" => $hashedPassword]));
        }
    }

    /**
     * Process all agencies starting from the last processed ID.
     *
     * @param RedisService $redisService
     */
    private function processAllAgencies(RedisService $redisService)
    {
        $lastProcessedAgencyId = $this->getLastProcessedAgencyId();
        $agencies = $this->getAgenciesToProcess($lastProcessedAgencyId);

        if ($agencies->isEmpty()) {
            return;
        }

        foreach ($agencies as $agency) {
            $hashedPassword = Hash::make($agency->site_password);
            $redisService->set('site_password_' . $agency->site_password, $hashedPassword);
            $this->info(json_encode(["agency password for $agency->id" => $hashedPassword]));
        }

        $this->updateConsoleEventStatus($agencies->max('id'));
    }

    /**
     * Get the ID of the last processed agency.
     *
     * @return int
     */
    private function getLastProcessedAgencyId(): int
    {
        $eventStatus = ConsoleEventStatus::where([
            'event_flag' => 'site_password_cache',
            'event_date' => Carbon::now()->format('Y-m-d')
        ])->first();

        if (!$eventStatus) {
            $eventStatus = ConsoleEventStatus::where([
                'event_flag' => 'site_password_cache',
                'event_date' => Carbon::now()->subDay()->format('Y-m-d')
            ])->first();
        }

        if ($eventStatus) {
            return $eventStatus->event_max_id === Agency::max('id') ? 0 : $eventStatus->event_max_id;
        }

        return 0;
    }

    /**
     * Get agencies to process, based on the last processed agency ID.
     *
     * @param int $lastProcessedAgencyId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getAgenciesToProcess(int $lastProcessedAgencyId)
    {
        return Agency::select('id', 'site_password')
            ->where('id', '>=', $lastProcessedAgencyId)
            ->whereNotNull('site_password')
            ->limit(500)
            ->get();
    }

    /**
     * Update the ConsoleEventStatus with the ID of the last processed agency.
     *
     * @param int $maxAgencyId
     */
    private function updateConsoleEventStatus(int $maxAgencyId)
    {
        ConsoleEventStatus::updateOrCreate(
            ['event_flag' => 'site_password_cache', 'event_date' => Carbon::now()->format('Y-m-d')],
            ['event_max_id' => $maxAgencyId]
        );
    }
}
