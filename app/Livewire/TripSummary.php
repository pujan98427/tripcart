<?php

namespace App\Livewire;

use App\Models\Trip;
use App\Models\TripDate;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;

class TripSummary extends Component
{
    public $trip = [];

    public $tripDates = [];

    public array $categoryId = [];

    public $priceCategories = [];

    public $dateWithPrice = [];

    public array $travellerDetail = [];

    public array $initialPriceForReference = [];

    public function mount(Trip $trip, Collection $tripDates, Collection $categories, TripDate $date): void
    {
        $this->trip = $trip;
        $this->tripDates = $tripDates;
        $this->dateWithPrice = $date;
        $categories->each(fn($category) => $this->travellerDetail[$category->id] = 0);
        $this->priceCategories = $categories;
        $this->generateInitialPrice();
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

    public function generateInitialPrice(): void
    {
        $tempPrice = [];

        if ($this->dateWithPrice->prices->count() > 0) {

            foreach ($this->dateWithPrice->prices as $price) {
                $tempPrice[] = [
                    'category_id' => $price->trip_price_category_id,
                    'selling_price' => $price->selling_price,
                    'crossed_price' => $price->crossed_price
                ];
            }

            foreach ($tempPrice as $temp) {
                foreach ($this->priceCategories as $category) {

                    if ($category->id === $temp['category_id']) {
                        $this->initialPriceForReference[] = [
                            'label' => $category->localized ?? $category->label,
                            'category' => $category->id,
                            'selling_price' => $temp['selling_price'],
                            'crossed_price' => $temp['crossed_price']
                        ];
                    }
                }
            }

            return;
        }

        foreach ($this->trip->prices as $price) {
            $tempPrice[] = [
                'category_id' => $price->trip_price_category_id,
                'selling_price' => $price->selling_price,
                'crossed_price' => $price->crossed_price
            ];
        }

        foreach ($tempPrice as $temp) {
            foreach ($this->priceCategories as $category) {
                if ($category->id === $temp['category_id']) {
                    $this->initialPriceForReference[] = [
                        'label' => $category->localized ?? $category->label,
                        'category' => $category->id,
                        'selling_price' => $temp['selling_price'],
                        'crossed_price' => $temp['crossed_price']
                    ];
                }
            }
        }
    }

    #[Computed]
    public function totalPrice(): int
    {
        $total = 0;

        foreach ($this->initialPriceForReference as $price) {
            $total = $this->travellerDetail[$price['category']] * (int)$price['selling_price'];
        }

        return $total;
    }

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\Foundation\Application
    {
        return view('livewire.trip-summary');
    }
}
