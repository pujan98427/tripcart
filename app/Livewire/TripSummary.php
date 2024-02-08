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
    public array $initialServicesForReference = [];

    public int $travellerSubtotal = 0;
    public int $travellerDiscount = 0;
    public $extraServices = [];
    public int $extraServiceSubtotal = 0;

    public function mount(Trip $trip, Collection $tripDates, Collection $categories, TripDate $date, Collection $extraServices): void
    {
        $this->trip = $trip;
        $this->tripDates = $tripDates;
        $this->dateWithPrice = $date;
        $categories->each(fn ($category) => $this->travellerDetail[$category->id] = 0);
        $this->priceCategories = $categories;
        $this->extraServices = $extraServices;
        $this->generateInitialPrice();
        $this->generateServicePrice();
    }

    #[On('update-traveller-count')]
    public function updateTravelerCount(int $id, string $type = 'add'): void
    {
        if ($type === 'add') {
            $this->travellerDetail[$id] += 1;
            foreach ($this->initialPriceForReference as $price) {
                if ($price['category'] === $id) {
                    $this->travellerSubtotal += $price['selling_price'];
                    $this->travellerDiscount += $price['crossed_price'] > $price['selling_price'] ? $price['crossed_price'] - $price['selling_price'] : 0;
                }
            }

            return;
        }

        if ($this->travellerDetail[$id] > 0) {
            $this->travellerDetail[$id] -= 1;
            foreach ($this->initialPriceForReference as $price) {
                if ($price['category'] === $id) {
                    $this->travellerSubtotal -= $price['selling_price'];
                    $this->travellerDiscount -= $price['crossed_price'] > $price['selling_price'] ? $price['crossed_price'] - $price['selling_price'] : 0;
                }
            }
        }
    }

    #[On('update-extra-service')]
    public function updateExtraServicePrice(array $service_item, int $quantity): void
    {
        $this->extraServiceSubtotal = 0;
        foreach ($this->initialServicesForReference as $index => $service_reference) {
            if ($service_reference['id'] == $service_item['extra_service_id']) {
                $service_reference['service_title'] = $service_item['title'];
                $service_reference['price'] = $service_item['price'];
                $service_reference['quantity'] = $quantity;
                $this->initialServicesForReference[$index] = $service_reference;
                $this->extraServiceSubtotal += $service_reference['price'] * $service_reference['quantity'];
            } else {
                $this->extraServiceSubtotal += $service_reference['price'] * $service_reference['quantity'];
            }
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

    #[Computed]
    public function travellerTotalPrice(): int
    {
        return $this->travellerSubtotal - $this->travellerDiscount + $this->extraServiceSubtotal;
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

    public function generateServicePrice()
    {
        foreach ($this->extraServices as $service) {
            $item = $service->extra_service_items->first();
            array_push($this->initialServicesForReference, ['id' => $service->id, 'title' => $service->title, 'service_title' => $item->title, 'price' => $item->price, 'quantity' => 0]);
        }
        foreach ($this->initialServicesForReference as $service) {
            $this->extraServiceSubtotal += $service['price'] * $service['quantity'];
        }
    }

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\Foundation\Application
    {
        return view('livewire.trip-summary');
    }
}
