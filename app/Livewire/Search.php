<?php

namespace App\Livewire;

use App\Http\Resources\DefaultSeoMapper;
use App\Http\Resources\SeoMapper;
use App\Models\Agency;
use App\Models\DifficultyLevel;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\TripPrice;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Cache;

class Search extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $seoTripSlug;
    public $seoDestinationSlug;
    public $seoActivitySlug;
    public $destinationSlug;
    public $destinationChildSlug;
    public $activitySlug;

    public $title = "Search";
    public $description = null;
    public $destinations = [];
    public $activities = [];
    public $difficultyLevels = [];
    public $durations = [];
    public $minPrice = null;
    public $maxPrice = null;
    //seo variables
    public $decodedDescription = null;
    public $seoMataHeaders = [];
    public $seoData = null;
    public $seoFacebook = null;
    public $seoTwitter = null;
    public $roundOffDiscount = 0;

    public $parentFilterDestinations = [];
    public $filterDestinations = [];
    public $filterActivities = [];
    public $filterDifficultyLevels = [];
    public $filterDates = "";
    public $filterDurations = [];
    public $filterStartDuration = null;
    public $filterEndDuration = null;
    public $filterPrices = [];

    #[Session]
    public $account;

    public $userId;

    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $sorting = 'created_at,desc';

    public $showAllActivityFilters = false;
    public $showAllActivityFiltersText = 'Show All';
    public $currency = '';
    public $navigations = [];
    public $params = [];

    public function mount(): void
    {
        if (request()->has('date')) {
            $this->filterDates = request()->get('date');
        }
        $user_agency_default_menu_cache_name = "user_agency_default_menu_" . clientDomainKey();
        if (Cache::has($user_agency_default_menu_cache_name)) {
            $agency = Cache::get($user_agency_default_menu_cache_name);
        } else {
            $agency = Agency::with([
                'user.Seo',
                'defaultOfManyMenu' => fn($q) => $q->with([
                    'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id')
                ])
            ])->filterByDomain()->first();
            Cache::put($user_agency_default_menu_cache_name, $agency, now()->addDay());
        }
        $this->roundOffDiscount = $agency->getValue("round_off_discount") ?? 0;
        $agency_trip_price_cache_name = "agency_trip_price_{$agency->id}";
        if (Cache::has($agency_trip_price_cache_name)) {
            $prices = Cache::get($agency_trip_price_cache_name);
        } else {
            $prices = TripPrice::whereHas(
                'Trip',
                function ($query) use ($agency) {
                    $query->whereAgencyId($agency->id);
                    $query->where('is_published', true);
                }
            )
//                ->selectRaw('MAX(selling_price) AS maxPrice, MIN(selling_price) AS minPrice')
                ->selectRaw('MAX(CAST(selling_price AS DECIMAL(10, 2))) AS maxPrice, MIN(CAST(selling_price AS DECIMAL(10, 2))) AS minPrice')
                ->where('is_default', true)
                ->first();
            Cache::put($agency_trip_price_cache_name, $prices, now()->addDay());
        }
        $this->minPrice = 0;
        $this->maxPrice = $prices->maxPrice;

        /*
         * Set values for filters
         */
        if (!blank(request('destination'))) {
            $this->destinationSlug = request('destination');
        }

        if (!blank(request('minPrice')) and !blank(request('maxPrice'))) {
            $minPrice = (int) request('minPrice');
            $maxPrice = (int) request('maxPrice');

            $this->minPrice = $minPrice;
            $this->maxPrice = ($maxPrice == 0) ? $prices->maxPrice : $maxPrice;

            $this->filterPrices = [(int)$this->minPrice, (int)$this->maxPrice];
        }

        if (!blank(request('activity'))) {
            $activity = TripActivity::whereSlug(request('activity'))
                ->whereAgencyId($agency->id)
                ->first();
            if ($activity) {
                $this->filterActivities = [$activity->id];
            }
        }

        if (!blank(request('startDuration')) and request('endDuration')) {
            $this->filterStartDuration = request('startDuration');
            $this->filterEndDuration = request('endDuration');
            $this->filterDurations = [$this->filterStartDuration, $this->filterEndDuration];
        }


        $this->navigations = $agency->navigationMenuProvider();
        $this->currency = $agency->currency;

        $this->userId = $agency->user->id;
        $this->seoTripSlug = data_get($agency, 'seo.trip');
        $this->seoDestinationSlug = data_get($agency, 'seo.destination');
        $this->seoActivitySlug = data_get($agency, 'seo.activity');
        $this->setDefaultTitle();

        if (!empty($this->destinationSlug)) {
            $destination = TripDestination::query()
                ->with(["seoSetting", "seoSocialSetting.galleries"])
                ->where(
                    [
                        'slug' => $this->destinationChildSlug ? $this->destinationChildSlug : $this->destinationSlug,
                        'agency_id' => $agency->id,
                    ]
                )
                ->select('id', 'name', 'slug', 'description', 'parent_id')
                ->first();

//            if trying to access child destination without parent destination and request param destination is null
            if ($destination && $destination->parent_id !== null && is_null($this->destinationChildSlug) && is_null(request('destination'))) {
               abort(404);
            }
            if (!$destination) {
                abort(404);
            }

            if (data_get($destination, 'parent_id') === null) {
                $this->parentFilterDestinations[] = $destination->id;
            } else {
                $this->filterDestinations[] = $destination->id;
            }

            $this->title = $destination->name;
            $this->description = $destination->description;
            //seo data populate
            if ($destination->description !== "" && $destination->description !== '""' && $destination->description !== null && $destination->description !== 'null') {
                $this->decodedDescription = $destination && $destination->description ? $destination->description : null;
            }

            $seoMataHeader = $destination->seoSetting?: new \stdClass();
            if ($destination->seoSocialSetting && count($destination->seoSocialSetting) > 0) {
                $seoMataHeader->socialSettings = $destination->seoSocialSetting;
                $mapper = new SeoMapper();
                $this->seoMataHeaders = $mapper->toArray($seoMataHeader);
            }else{
                $mapper                = new DefaultSeoMapper();
                $this->seoMataHeaders  = $mapper->toArray($destination);
            }
        }

        if (!empty($this->activitySlug)) {
            $activity = TripActivity::query()
                ->with(["seoSetting", "seoSocialSetting.galleries"])
                ->where(
                    [
                        'slug' => $this->activitySlug,
                        'agency_id' => $agency->id,
                    ]
                )
                ->select('id', 'slug', 'name', 'description')
                ->first();

            if (is_null($activity)) {
                abort(404);
            }

            $this->filterActivities[] = $activity->id;
            $this->title = $activity->name;
            $this->description = $activity->description;
            //seo data populate
            if ($activity->description !== "" && $activity->description !== '""' && $activity->description !== null && $activity->description !== 'null') {
                $this->decodedDescription = $activity && $activity->description ? $activity->description : null;
            }
            $seoMataHeader = $activity->seoSetting?: new \stdClass();
            if ($activity->seoSocialSetting && count($activity->seoSocialSetting) > 0) {
                $seoMataHeader->socialSettings = $activity->seoSocialSetting;
                $mapper = new SeoMapper();
                $this->seoMataHeaders = $mapper->toArray($seoMataHeader);
            }else{
                $mapper          = new DefaultSeoMapper();
                $this->seoMataHeaders  = $mapper->toArray($activity);
            }
        }

        $agency_trip_destinations_cache_name = "agency_trip_destinations_{$agency->id}";
        if (Cache::has($agency_trip_destinations_cache_name)) {
            $this->destinations = Cache::get($agency_trip_destinations_cache_name);
        } else {
            $this->destinations = TripDestination::query()
                ->where('agency_id', $agency->id)
                ->where('parent_id', null)
                ->with(
                    [
                        'childDestinations' => function ($query) {
                            $query->withCount(['trips' => function ($builder) {
                                $builder->where('is_published', true);
                            }]);
                        }
                    ]
                )
                ->withCount(['trips' => function ($builder) {
                    $builder->where('is_published', true);
                }])
                ->get()
                ->sortByDesc('created_by');
            Cache::put($agency_trip_destinations_cache_name, $this->destinations, now()->addDay());
        }
        $agency_trip_durations_cache_name = "agency_trip_durations_{$agency->id}";
        if (Cache::has($agency_trip_durations_cache_name)) {
            $this->durations = Cache::get($agency_trip_durations_cache_name);
        } else {
            $this->durations = Trip::query()
                ->where('agency_id', $agency->id)
                ->where('duration_value_day', '<>', null)
                ->where('is_published', true)
                ->select('duration_value_day')
                ->orderBy('duration_value_day')
                ->groupBy('duration_value_day')
                ->get()
                ->pluck('duration_value_day');
            Cache::put($agency_trip_durations_cache_name, $this->durations, now()->addDay());
        }
        if ($this->durations->isEmpty()) {
            $this->durations = collect([5]);
        }
        $agency_trip_activities_cache_name = "agency_trip_activities_{$agency->id}";
        if (Cache::has($agency_trip_activities_cache_name)) {
            $this->activities = Cache::get($agency_trip_activities_cache_name);
        } else {
            $this->activities = TripActivity::where('agency_id', $agency->id)->withCount(['trips' => function ($builder) {
                $builder->where('is_published', true);
            }])->get();
            Cache::put($agency_trip_activities_cache_name, $this->activities, now()->addDay());
        }
        $agency_difficulty_levels_cache_name = "agency_difficulty_levels_{$agency->id}";
        if (Cache::has($agency_difficulty_levels_cache_name)) {
            $this->difficultyLevels = Cache::get($agency_difficulty_levels_cache_name);
        } else {
            $this->difficultyLevels = DifficultyLevel::where('agency_id', $agency->id)->withCount(['trips' => function ($builder) {
                $builder->where('is_published', true);
            }])->get();
            Cache::put($agency_difficulty_levels_cache_name, $this->difficultyLevels, now()->addDay());
        }

        if (!blank(request('difficulty'))) {
            $difficulty_level = $this->difficultyLevels->where('slug', request('difficulty'))->first();
            $this->filterDifficultyLevels = [$difficulty_level->id];
        }
        $this->params = request()->query();
    }

    private function setDefaultTitle(): void
    {
        $this->title = Str::title(Str::replace('-', ' ', $this->seoTripSlug));
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.search', ['trips' => $this->applySearch(), "params" => $this->params, 'monthLists' => $this->getMonthlyTripCounts()]);
    }

    private function applySearch()
    {
        return Trip::query()
            ->with(['destinations', 'activities', 'difficultyLevel', 'defaultPrice', 'galleries'])
            ->where('agency_id', agency('id'))
            ->where('is_published', true)
            ->where('initial_factory', false)
            ->when(!empty($this->filterDestinations) || !empty($this->parentFilterDestinations), function ($query) {
                $filters = $this->filterDestinations;
                $parentFilters = $this->parentFilterDestinations;
                foreach ($parentFilters as $parentFilterId) {
                    $filters[] = $parentFilterId;
                    $parentDestination = TripDestination::with('childDestinations')->where('agency_id', agency()->id)->whereId($parentFilterId)->first();
                    if ($parentDestination) {
                        $filters = array_merge($filters, $parentDestination->childDestinations->pluck('id')->toArray());
                    }
                    $filters = array_unique($filters);
                }

                $query->whereHas('destinations', function ($q) use ($filters) {
                    $q->whereIn('trip_destination_id', $filters);
                });
            })
            ->when(!empty($this->filterActivities), function ($query) {
                $query->whereHas('activities', function ($q) {
                    $q->whereIn('trip_activity_id', $this->filterActivities);
                });
            })
            ->when(!empty($this->filterDifficultyLevels), function ($query) {
                $query->whereIn('difficulty_level_id', $this->filterDifficultyLevels);
            })->when(!empty($this->filterDates), function ($query) {
                $filterDates = $this->filterDates;
                list($year, $month) = explode('-', $filterDates);
                $endOfMonth = Carbon::parse($year. '-'. $month . '-01')->endOfMonth()->format('Y-m-d');
                $startOfMonth = Carbon::parse($year. '-'. $month . '-01')->startOfMonth()->format('Y-m-d');
                $query->whereHas('dates', function ($q) use ($year, $month, $endOfMonth, $startOfMonth) {
                    $this->applyDateFilter($q, $year, $month, $endOfMonth, $startOfMonth);
                });
            })
            ->when(!empty($this->filterDurations), function ($query) {
                $query->whereBetween('duration_value_day', $this->filterDurations);
            })
            ->when(!empty($this->filterPrices), function ($query) {
                $query->whereHas('defaultPrice', function ($q) {
                    $q->whereBetween('selling_price', $this->filterPrices);
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(config('travel-sass.search_per_page'));
    }

    private function applyDateFilter($query, $year, $month, $endOfMonth, $startOfMonth): void
    {
        $query->where(function ($query) use ($year, $month, $endOfMonth, $startOfMonth) {
            $query->where(function ($subQuery) use ($year, $month) {
                $subQuery->where('repeat_enabled', 0)
                    ->whereYear('starting_at', $year)
                    ->whereMonth('starting_at', $month);
            })->orWhere(function ($subQuery) use ($endOfMonth, $startOfMonth) {
                $subQuery->where('repeat_enabled', 1)
                    ->whereDate('starting_at', '<=', $endOfMonth)
                    ->where(function ($innerQuery) use ($startOfMonth) {
                        $innerQuery->whereNull('repeat_ends_at')
                            ->orWhereDate('repeat_ends_at', '>=', $startOfMonth);
                    });
            });
        });
    }

    private function getMonthlyTripCounts()
    {
        $monthlyDates = generateMonthlyArray();
        $result = [];

        foreach ($monthlyDates as $key => $date) {
            $yearMonth = $date . '-01';
            list($year, $month) = explode('-', $date);
            $endOfMonth = Carbon::parse($yearMonth . '-01')->endOfMonth()->format('Y-m-d');
            $startOfMonth = Carbon::parse($yearMonth . '-01')->startOfMonth()->format('Y-m-d');
            $tripCount = Trip::query()
                ->where('agency_id', agency('id'))
                ->where('is_published', true)
                ->where('initial_factory', false)
                ->whereHas('dates', function ($q) use ($year, $month, $endOfMonth, $startOfMonth) {
                    $this->applyDateFilter($q, $year, $month, $endOfMonth, $startOfMonth);
                })
                ->count();

            $result[$key] = ['date' => $date, 'count' => $tripCount];
        }


        return $result;
    }


    public function rendered($view, $html)
    {
        $this->dispatch('contentChanged');
    }

    public function hydrate()
    {
        $this->destinations->loadCount(['trips' => function ($builder) {
            $builder->where('is_published', true);
        }]);
        foreach ($this->destinations as $destination) {
            $destination->childDestinations->loadCount(['trips' => function ($builder) {
                $builder->where('is_published', true);
            }]);
        }

        $this->activities->loadCount(['trips' => function ($builder) {
            $builder->where('is_published', true);
        }]);

        $this->difficultyLevels->loadCount(['trips' => function ($builder) {
            $builder->where('is_published', true);
        }]);
    }

    public function updated()
    {
        $this->resetPage();
        $this->applySearch();
        // $this->dispatch('contentChanged');
    }

    #[On('clear-filters')]
    public function clearFilters(): void
    {
        $this->reset('parentFilterDestinations');
        $this->reset('filterDestinations');
        $this->reset('filterActivities');
        $this->reset('filterDifficultyLevels');
        $this->reset('filterDates');
        $this->reset('sortField');
        $this->reset('sortDirection');
        $this->reset('filterDurations');
        $this->reset('filterPrices');
        $this->reset('minPrice');
        $this->reset('maxPrice');
        $this->resetPage();
        $this->applySearch();
    }

    public function setSorting($sortData): void
    {
        $this->resetPage();
        [$this->sortField, $this->sortDirection] = explode(',', $sortData);
    }

    #[On('set-filter-durations')]
    public function setFilterDurations($filterDurations)
    {
        $this->resetPage();
        $this->filterDurations = $filterDurations;
    }

    #[On('set-filter-prices')]
    public function setFilterPrices($filterPrices)
    {
        $this->resetPage();
        $filterPrices = array_map('intval', $filterPrices);
        $this->filterPrices = $filterPrices;
    }

    public function toggleShowAllActivityFilters()
    {
        if (!$this->showAllActivityFilters) {
            $this->showAllActivityFiltersText = 'Show Less';
        } else {
            $this->reset('showAllActivityFiltersText');
        }
        $this->showAllActivityFilters = !$this->showAllActivityFilters;
    }
}
