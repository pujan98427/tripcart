<?php

namespace App\Livewire;

use App\Http\Resources\DefaultSeoMapper;
use App\Http\Resources\SeoMapper;
use App\Models\Agency;
use App\Models\CustomTourCategory;
use App\Models\CustomTripInfo;
use App\Models\DifficultyLevel;
use App\Models\PageSeoSetting;
use App\Models\PageSocialSeoSetting;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\TripPrice;
use App\Services\Redis\Client\RedisService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Attributes\Session;
use Livewire\Component;
use Livewire\WithPagination;

class Search extends Component
{
    use WithPagination;

    public $page = 1;
    protected $queryString = ['page'];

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
    public $convertedMaxPrice = null;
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
    public $customTourCategoryFilters = [];
    public $filterDifficultyLevels = [];
    public $filterDates = "";
    public $filterDurations = [];
    public $filterStartDuration = null;
    public $filterEndDuration = null;
    public $filterPrices = [];

    public $show_difficulty_level = true;
    public $show_destination_info = true;
    public $show_activity_info = true;
    public $show_age_range_info = true;
    public $show_group_size_info = true;
    #[Session]
    public $account;

    public $userId;

    public $searchKey = '';
    public $searchQuery = '';
    public $sortField = 'published_on';
    public $sortDirection = 'desc';
    public $sorting = 'published_on,desc';

    public $showAllActivityFilters = false;
    public $showAllActivityFiltersText = 'Show All';
    public $currency = '';
    public $params = [];
    public int|float $exchangeRate = 1;
    public $tourCustomFilters=[];
    public $activeTourInfoIn=[];
    public $faq_schemas = [];
    public function mount(): void
    {
        $redisService = new RedisService();
        
        if (request()->has('date')) {
            $this->filterDates = request()->get('date');
        }
        $agency = agency();
        $this->activeTourInfoIn = $redisService->get('active-tour-infos-search-page');
        if(!$this->activeTourInfoIn){
            $this->activeTourInfoIn = CustomTripInfo::where(['agency_id' => $agency->id, 'show_in_trip_list' => true])->pluck('slug')->toArray();
            $redisService->set('active-tour-infos-search-page', $this->activeTourInfoIn);
        }
        $this->roundOffDiscount = roundOffDiscount();
        $prices = $redisService->get('trip-prices');
        if (!$prices) {
            $prices = TripPrice::whereHas(
                'Trip',
                function ($query) use ($agency) {
                    $query->whereAgencyId($agency->id);
                    $query->where('is_published', true);
                }
            )
                ->selectRaw('MAX(CAST(selling_price AS DECIMAL(10, 2))) AS maxPrice, MIN(CAST(selling_price AS DECIMAL(10, 2))) AS minPrice')
                ->where('is_default', true)
                ->first();
            $redisService->set('trip-prices', $prices);
            $prices = $redisService->get('trip-prices');
        }
        $this->minPrice = 0;
        $this->maxPrice = $prices->maxPrice;
        $this->exchangeRate = getExchangeRate();
        $this->convertedMaxPrice = $this->maxPrice * $this->exchangeRate;
        $this->maxPrice = $this->convertedMaxPrice;

        $this->show_difficulty_level = $agency->custom_trip_infos->where('slug', 'difficulty')->first()?->status;
        $this->show_destination_info = $agency->custom_trip_infos->where('slug', 'destination')->first()?->status;
        $this->show_activity_info = $agency->custom_trip_infos->where('slug', 'activities')->first()?->status;
        $this->show_age_range_info = $agency->custom_trip_infos->where('slug', 'age-range')->first()?->status;
        $this->show_group_size_info = $agency->custom_trip_infos->where('slug', 'group-size')->first()?->status;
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
            $activitySlug = request('activity');
            $activity = $redisService->get("trip-activity-$activitySlug");
            if (!$activity) {
                $activity = TripActivity::whereSlug($activitySlug)
                    ->with(["seoSetting", "seoSocialSetting.galleries"])
                    ->whereAgencyId($agency->id)
                    ->first();
                $redisService->set("trip-activity-$activitySlug", $activity);
                $activity = $redisService->get("trip-activity-$activitySlug");
            }
            if ($activity) {
                $this->filterActivities = [$activity->id];
            }
        }

        if (!blank(request('startDuration')) and request('endDuration')) {
            $this->filterStartDuration = request('startDuration');
            $this->filterEndDuration = request('endDuration');
            $this->filterDurations = [$this->filterStartDuration, $this->filterEndDuration];
        }


        $this->currency = $agency->currency;

        $this->userId = $agency->user->id;
        $this->seoTripSlug = data_get($agency, 'seo.trip');
        $this->seoDestinationSlug = data_get($agency, 'seo.destination');
        $this->seoActivitySlug = data_get($agency, 'seo.activity');

        // get seo setting for search page
        $this->seoMataHeaders = $this->seoMetaHeaders();
        $this->params = request()->query();

        $this->setDefaultTitle();

        if (!empty($this->destinationSlug)) {
            $destinationSlug = $this->destinationChildSlug ? $this->destinationChildSlug : $this->destinationSlug;
            $destination = $redisService->get("trip-destination-$destinationSlug");
            if (!$destination) {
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
                $redisService->set("trip-destination-$destinationSlug", $destination);
                $destination = $redisService->get("trip-destination-$destinationSlug");
            }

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

            if (request()->is("{$this->seoDestinationSlug}/*")) {
                $this->title = $destination->name;
                $seoMataHeader = $destination->seoSetting ?: new \stdClass();
                if ($destination->seoSocialSetting && count($destination->seoSocialSetting) > 0) {
                    $seoMataHeader->socialSettings = $destination->seoSocialSetting;
                    $mapper = new SeoMapper();
                    $this->seoMataHeaders = $mapper->toArray($seoMataHeader);
                } else {
                    // add default seo meta headers
                    $mapper                = new DefaultSeoMapper();
                    $this->seoMataHeaders  = $mapper->toArray($destination);
                }
            }
            $this->description = $destination->description;
            //seo data populate
            if ($destination->description !== "" && $destination->description !== '""' && $destination->description !== null && $destination->description !== 'null') {
                $this->decodedDescription = $destination && $destination->description ? $destination->description : null;
                // Generate FAQ schemas from destination description
                $this->faq_schemas = editorToFAQs($destination->description);
            }
        }

        if (!empty($this->activitySlug)) {
            $activity = $redisService->get("trip-activity-$this->activitySlug");
            if (!$activity) {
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
                $redisService->set("trip-activity-$this->activitySlug", $activity);
                $activity = $redisService->get("trip-activity-$this->activitySlug");
            }

            if (is_null($activity)) {
                abort(404);
            }

            $this->filterActivities[] = $activity->id;
            if (request()->is("{$this->seoActivitySlug}/*")) {
                $this->title = $activity->name;

                $seoMataHeader = $activity->seoSetting ?: new \stdClass();
                if ($activity->seoSocialSetting && count($activity->seoSocialSetting) > 0) {
                    $seoMataHeader->socialSettings = $activity->seoSocialSetting;
                    $mapper = new SeoMapper();
                    $this->seoMataHeaders = $mapper->toArray($seoMataHeader);
                } else {
                    // add default seo meta headers
                    $mapper          = new DefaultSeoMapper();
                    $this->seoMataHeaders  = $mapper->toArray($activity);
                }
            }
            $this->description = $activity->description;
            //seo data populate
            if ($activity->description !== "" && $activity->description !== '""' && $activity->description !== null && $activity->description !== 'null') {
                $this->decodedDescription = $activity && $activity->description ? $activity->description : null;
                // Generate FAQ schemas from activity description
                $this->faq_schemas = editorToFAQs($activity->description);
            }
        }

        $this->destinations = $redisService->get("destinations");
        if (!$this->destinations) {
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

            $redisService->set("destinations", $this->destinations);
            $this->destinations = $redisService->get("destinations");
        }

        $this->durations = $redisService->get("duration_days_value");
        if (!$this->durations) {
            $this->durations = Trip::query()
                ->where('agency_id', $agency->id)
                ->where('duration_value_day', '<>', null)
                ->where('is_published', true)
                ->select('duration_value_day')
                ->orderBy('duration_value_day')
                ->groupBy('duration_value_day')
                ->get()
                ->pluck('duration_value_day');
            $redisService->set("duration_days_value", $this->durations);
            $this->durations = $redisService->get("duration_days_value");
        }

        if ($this->durations->isEmpty()) {
            $this->durations = collect([5]);
        }
        $this->activities = $redisService->get("activities-with-count");
        if (!$this->activities) {
            $this->activities = TripActivity::where('agency_id', $agency->id)->withCount(['trips' => function ($builder) {
                $builder->where('is_published', true);
            }])->get();
            $redisService->set("activities-with-count", $this->activities);
            $this->activities = $redisService->get("activities-with-count");
        }

        $this->difficultyLevels = $redisService->get("defficulty-levels");
        if (!$this->difficultyLevels) {
            $this->difficultyLevels = DifficultyLevel::where('agency_id', $agency->id)->withCount(['trips' => function ($builder) {
                $builder->where('is_published', true);
            }])->get();
            $redisService->set("defficulty-levels", $this->difficultyLevels);
            $this->difficultyLevels = $redisService->get("defficulty-levels");
        }


        if (!blank(request('difficulty'))) {
            $difficultyLevelsCollection = is_object($this->difficultyLevels) ? $this->difficultyLevels : collect($this->difficultyLevels ?: []);
            $difficulty_level = $difficultyLevelsCollection->where('slug', request('difficulty'))->first();
            if ($difficulty_level) {
                $this->filterDifficultyLevels = [$difficulty_level->id];
            }
        }
        $this->tourCustomFilters = CustomTourCategory::with(['subCategories'=>function($query) use ($agency){
            $query->withCount(['trips' => function ($builder) use ($agency) {
                $builder->where('is_published', true)->where('agency_id', $agency->id);
            }]);
        }])->where('agency_id', $agency->id)->orderBy('order')->get()->map(function ($category) {
            return [
                'title' => $category->title,
                'slug' => $category->slug,
                'subCategories' => $category->subCategories->map(function ($subCategory) {
                    return [
                        'id' => $subCategory->id,
                        'title' => $subCategory->title,
                        'slug' => $subCategory->slug,
                        'trips_count' => $subCategory->trips_count,
                    ];
                }),
            ];
        });
    }

    private function setDefaultTitle(): void
    {
        $defaultTitle = Str::title(Str::replace('-', ' ', $this->seoTripSlug));
        $this->title = $defaultTitle;
    }

    // #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.search', [
            'trips' => $this->applySearch(), 
            'params' => $this->params, 
            'monthLists' => $this->getMonthlyTripCounts(),
            'faq_schemas' => $this->faq_schemas
        ])
            ->layout('components.layouts.app', ['title' => $this->title]);
    }

    private function applySearch()
    {
        $query = Trip::query()
            ->with(['destinations', 'activities', 'difficultyLevel', 'defaultPrice', 'galleries', 'userTripInfos' => function($query) {
                $query->whereNotNull('value')->whereHasMorph('infoable', [\App\Models\CustomTripInfo::class], function ($q) {
                    $q->where(['show_in_trip_list'=> true, 'status'=>true])->whereNotIn('slug', [
                        "duration",
                        "age-range",
                        "destination",
                        "group-size",
                        "activities",
                        "difficulty",
                    ]);
                });
            }, 'userTripInfos.infoable', 'prices' => function ($query) {
                $query->with(['groupDiscounts', 'tripPackage:id,slug', 'TripPriceCategory:id,label,slug']);
            }])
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
                $endOfMonth = Carbon::parse($year . '-' . $month . '-01')->endOfMonth()->format('Y-m-d');
                $startOfMonth = Carbon::parse($year . '-' . $month . '-01')->startOfMonth()->format('Y-m-d');
                $query->whereHas('dates', function ($q) use ($year, $month, $endOfMonth, $startOfMonth) {
                    $this->applyDateFilter($q, $year, $month, $endOfMonth, $startOfMonth);
                });
            })
            ->when(!empty($this->filterDurations), function ($query) {
                $query->whereBetween('duration_value_day', $this->filterDurations);
            })
            ->when(!empty($this->filterPrices), function ($query) {
                //convert back to original price
                $filterPrices = array_map(function ($price) {
                    return (int) round($price / getExchangeRate());
                }, $this->filterPrices);
                $query->whereHas('defaultPrice', function ($q) use ($filterPrices) {
                    $q->whereBetween('selling_price', $filterPrices);
                });
            })
            ->when(!empty($this->searchKey), function ($query) {
                $searchTerm = "%{$this->searchKey}%";
                $query->where(function ($query) use ($searchTerm) {
                    $query->whereRaw('LOWER(name) LIKE ?', [strtolower($searchTerm)])
                        ->orWhereRaw('LOWER(slug) LIKE ?', [strtolower($searchTerm)])
                        ->orWhereRaw('LOWER(excerpt) LIKE ?', [strtolower($searchTerm)])
                        ->orWhere(function ($query) use ($searchTerm) {
                            $query->whereRaw("JSON_SEARCH(LOWER(description->'$.blocks[*].data.text'), 'one', ?) IS NOT NULL", [strtolower($searchTerm)]);
                        });
                    $query->orWhereHas('activities', function ($q) use ($searchTerm) {
                            $q->whereRaw('LOWER(name) LIKE ?', [strtolower($searchTerm)])
                                ->orWhereRaw('LOWER(slug) LIKE ?', [strtolower($searchTerm)]);
                        })
                        ->orWhereHas('destinations', function ($q) use ($searchTerm) {
                            $q->whereRaw('LOWER(name) LIKE ?', [strtolower($searchTerm)])
                                ->orWhereRaw('LOWER(slug) LIKE ?', [strtolower($searchTerm)]);
                        });
                });
            })
            ->when(!empty($this->customTourCategoryFilters), function ($query) {
                $query->whereHas('customCategory', function ($q) {
                    $q->whereIn('custom_tour_sub_category_id', $this->customTourCategoryFilters);
                });
            })
            ->orderByRaw('CASE WHEN is_sticky = 1 THEN 0 ELSE 1 END, ' . $this->sortField . ' ' . $this->sortDirection . ', created_at ' . $this->sortDirection)
            ->paginate(config('travel-sass.search_per_page'));
            $this->handleScrollToTop();
            return $query;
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

    public function seoMetaHeaders()
    {
        $seoMataHeaders = [];
        $seoMataHeader  = PageSeoSetting::filterByAgency()->filterByTrip()->whereNull('seoable_id')->first() ?: new \stdClass();
        $socialSettings = PageSocialSeoSetting::with('galleries')->filterByAgency()->filterByTrip()->whereNull('seoable_id')->get();
        if ($socialSettings) {
            $seoMataHeader->socialSettings = $socialSettings;
            $mapper                        = new SeoMapper();
            $seoMataHeaders                = $mapper->toArray($seoMataHeader);
        }
        return $seoMataHeaders;
    }


    public function rendered($view, $html)
    {
        $this->dispatch('contentChanged');
    }

    public function hydrate()
    {

    }
    
    /**
     * Handle pagination state updates after page change
     */
    public function updatedPage($value)
    {
        // Update URL when page changes
        $this->dispatch('url-updated', ['page' => $value]);
        $this->dispatch('contentChanged');
    }

    /**
     * Handle page navigation and update URL
     */
    public function gotoPage($page)
    {
        $this->setPage($page);
        $this->dispatch('url-updated', ['page' => $page]);
        $this->dispatch('contentChanged');
    }

    public function handleScrollToTop()
    {
        $this->dispatch('scroll-to-top');
    }


    public function updated()
    {
        $this->resetPage();
        $this->applySearch();
        $this->dispatch('remove-body-overflow');
        $this->dispatch('contentChanged');
    }

    #[On('clear-filters')]
    public function clearFilters(): void
    {
        $redisService = new RedisService();
        $this->reset('parentFilterDestinations');
        $this->reset('filterDestinations');
        $this->reset('filterActivities');
        $this->reset('filterDifficultyLevels');
        $this->reset('filterDates');
        $this->reset('searchKey');
        $this->reset('sortField');
        $this->reset('sortDirection');
        $this->reset('filterDurations');
        $this->reset('filterPrices');
        $this->reset('minPrice');
        $this->reset('customTourCategoryFilters');
        $price = $redisService->get('trip-prices');
        if($price){
            $this->maxPrice = $price->maxPrice;
        }
        $this->resetPage();
        $this->applySearch();
        $this->dispatch('contentChanged');
    }

    public function updatedSearchQuery()
    {
        $this->searchKey = $this->searchQuery;
        $this->resetPage();
        $this->dispatch('contentChanged');
    }

    public function searchByKey(): void
    {
        $this->searchKey = $this->searchQuery;
        $this->resetPage();
        $this->dispatch('contentChanged');
    }

    public function setSorting($sortData): void
    {
        $this->resetPage();
        [$this->sortField, $this->sortDirection] = explode(',', $sortData);
        $this->dispatch('contentChanged');
    }

    #[On('set-filter-durations')]
    public function setFilterDurations($filterDurations)
    {
        $this->resetPage();
        $this->filterDurations = $filterDurations;
        $this->dispatch('contentChanged');
    }

    #[On('set-filter-prices')]
    public function setFilterPrices($filterPrices)
    {
        $this->resetPage();
        $filterPrices = array_map('intval', $filterPrices);
        $this->filterPrices = $filterPrices;
        $this->dispatch('contentChanged');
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

    /**
     * Handle pagination state updates after page change
     */
 

    public function getPageName()
    {
        return 'page';
    }
}
