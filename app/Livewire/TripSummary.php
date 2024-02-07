<?php

namespace App\Livewire;

use App\Models\Trip;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;

class TripSummary extends Component
{
    public $trip = [];

    public $tripDates = [];

    public array $categoryId = [];

    public array $travellerDetail = [];

    public function mount(Trip $trip, Collection $tripDates, Collection $categories): void
    {
        $this->trip = $trip;
        $this->tripDates = $tripDates;
        $categories->each(fn($category) => $this->travellerDetail[$category->id] = 0);
    }

    #[On('update-traveller-count')]
    public function updateTravelerCount(string $type = 'add', string|int $id): void
    {
        if ($type === 'add') {
            $this->travellerDetail[$id] += 1;

            return;
        }

        if ($this->travellerDetail[$id] > 0) {
            $this->travellerDetail[$id] -= 1;
        }
    }

    #[Computed]
    public function totalTraveller(): int
    {
        $total = 0;

        foreach ($this->travellerDetail as $count) {
            $total += $count;
        }

        return $total;
    }

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\Foundation\Application
    {
        return view('livewire.trip-summary');
    }
}
