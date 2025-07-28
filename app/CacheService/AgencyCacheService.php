<?php

namespace App\CacheService;

use App\Models\Agency;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;
use App\Services\Booking\BookingService;
use App\Traits\AgencyHomePage;
use Illuminate\Support\Facades\Artisan;

class AgencyCacheService extends BaseCacheService
{
    use ValidatesClassName, AgencyHomePage;
    protected $redisService;
    protected $model = Agency::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
    }

    /**
     * Update the Redis cache for a given agency.
     *
     * @param $agency
     * @return void
     */
    public function updateCache($agency): void
    {
        if($agency){
            $this->redisService->deleteMatching("-selected-currency");
            $agency = $agency->load(['countryDetails', 'agencyValues', "defaultOfManyMenu" => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ]), "seo", "feature"]);
            $this->redisService->set('agency', $agency);
            $currencyCode = BookingService::getCodeBasedOnSymbol($agency->currency);
            $this->redisService->set('currency', $agency->currency);
            $this->redisService->set('currency-code', $currencyCode);
            $this->redisService->set('seo', $agency->seo);
            $this->redisService->set('breadcrumb-settings', [
                'enabled' => $agency->seo->is_breadcrumb_enabled,
                'separator' => $agency->seo->breadcrumb_separator
            ]);
            $this->redisService->set('home-page-url', $this->useAgencyHomePage($agency));
            $this->redisService->set('feature', $agency->feature);
            $this->redisService->delete('translations');
            Artisan::call('app:site-password-cache', ['agency_id' => $agency->id]);
        }
    }

    public function resetCache($agency): void {
        $this->redisService->delete('agency');
        $this->redisService->delete('currency');
        $this->redisService->delete('currency-code');
        $this->redisService->delete('seo');
        $this->redisService->delete('breadcrumb-settings');
        $this->redisService->delete('home-page-url');
        $this->redisService->delete('feature');
        Artisan::call('app:site-password-cache', ['agency_id' => $agency->id]);
    }
}
