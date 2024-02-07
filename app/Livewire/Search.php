<?php

namespace App\Livewire;

use App\Models\Agency;
use App\Models\DifficultyLevel;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use Illuminate\Support\Facades\Route;
use Livewire\Component;
use Livewire\WithPagination;

class Search extends Component
{
    use WithPagination;

    public $destinations = [];
    public $activities = [];
    public $difficultyLevels = [];
    public $durations = [];

    public $filterDestinations = [];
    public $filterActivities = [];
    public $filterDifficultyLevels = [];
    public $title = "Search";

    #[Session]
    public $account;

    public $userId;

    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $sorting = 'created_at,desc';


    public function mount(): void
    {
        if (!isset($this->account)) {
            $this->account = Route::current()->parameter('account');
        }

        $agency = Agency::where('domain', $this->account)->first();
        $this->userId = $agency->user->id;

        $this->destinations = TripDestination::whereUserId($agency->user->id)
            ->where('parent_id', null)
            ->with([
                    'childDestinations' => function ($query) {
                        $query->withCount('trips');
                    }
                ]
            )
            ->withCount('trips')
            ->get()->sortByDesc('created_by');

        $this->durations = Trip::whereUserId($agency->user->id)
            ->where('duration_value_day', '<>', null)
            ->where('is_active', true)
            ->select('duration_value_day')
            ->orderBy('duration_value_day')
            ->groupBy('duration_value_day')
            ->get()
            ->pluck('duration_value_day');

        $this->activities = TripActivity::whereUserId($agency->user->id)->withCount('trips')->get();

        $this->difficultyLevels = DifficultyLevel::whereUserId($agency->user->id)->withCount('trips')->get();

        $this->applySearch();
    }

    private function applySearch()
    {
        return Trip::query()
            ->with(['destinations', 'activities', 'difficultyLevel', 'adultPrice', 'defaultImage.image'])
            ->where('user_id', $this->userId)
            ->where('is_active', true)
            ->when(!empty($this->filterDestinations), function ($query) {
                $query->whereHas('destinations', function ($q) {
                    $q->whereIn('trip_destination_id', $this->filterDestinations);
                });
            })
            ->when(!empty($this->filterActivities), function ($query) {
                $query->whereHas('activities', function ($q) {
                    $q->whereIn('trip_activity_id', $this->filterActivities);
                });
            })
            ->when(!empty($this->filterDifficultyLevels), function ($query) {
                $query->whereIn('difficulty_level_id', $this->filterDifficultyLevels);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(2);
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.search', ['trips' => $this->applySearch()]);
    }

    public function hydrate()
    {
        $this->destinations->loadCount('trips');
        foreach ($this->destinations as $destination) {
            $destination->childDestinations->loadCount('trips');
        }

        $this->activities->loadCount('trips');

        $this->difficultyLevels->loadCount('trips');
    }

    public function updated()
    {
        $this->resetPage();
        $this->applySearch();
    }

    public function clearFilter(): void
    {
        $this->reset('filterDestinations');
        $this->reset('filterActivities');
        $this->reset('filterDifficultyLevels');
        $this->reset('sortField');
        $this->reset('sortDirection');
        $this->resetPage();
        $this->applySearch();
    }

    public function setSorting($sortData): void
    {
        $this->resetPage();
        [$this->sortField, $this->sortDirection] = explode(',', $sortData);
    }
}
