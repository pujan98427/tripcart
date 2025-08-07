<?php

namespace App\Livewire;

use App\Models\TravelInsurance;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Livewire\Attributes\On;

class TravelInsurancePlan extends Component
{
    public mixed $insurancePlans = [];
    public TravelInsurance $travelInsurance;
    public $oldData = [];
    public string $currency = '';
    public int $travellerCount = 1;
    public int $days = 1;
    public float $pricePerTraveler = 0;
    private Collection $categories;

    /**
     * Mount the component with initial data.
     *
     * @param TravelInsurance $travelInsurance
     * @param Collection $insurancePlans
     * @param string $currency
     * @param $oldData
     * @param int $days
     * @return void
     */
    public function mount(TravelInsurance $travelInsurance, Collection $insurancePlans,  string $currency, $oldData, int $days, Collection $categories): void
    {
        $this->travelInsurance = $travelInsurance;
        $this->categories = $categories;
        $this->insurancePlans = $insurancePlans->sortBy("pivot.order")->map(function ($insurancePlan) use ($currency, $days) {
            $insurancePlan['short_description'] = $insurancePlan->pivot->short_description ?? '';
            $insurancePlan['coverage_details'] = $insurancePlan->pivot->coverage_details ?? '';
            $insurancePlan['label'] = $insurancePlan->pivot->label ?? '';
            $insurancePlan['is_default'] = $insurancePlan->pivot->is_default ?? 0;
            $insurancePlan['price'] = roundOff($insurancePlan->pivot->price ?? 0);
            $insurancePlan['percentage'] = roundOff($insurancePlan->pivot->price ?? 0);
            $insurancePlan['price_per_traveler'] =  0;
            $insurancePlan['price_per_day'] =  roundOff($insurancePlan['price'] / $days);

            return $insurancePlan;
        });
        $this->currency = $currency;
        $this->oldData = $oldData;

        if (count($oldData)) {
            $this->travellerCount = count($oldData['person']) ?? 1;
        } else {
            $this->travellerCount = 0;
            $categories->each(fn($category) => $this->travellerCount += $category->counter);
        }
    }

    public function pricePerTraveler(TravelInsurance $insurancePlan): float
    {
        if ($insurancePlan->pricing_type === 'fixed') {
            return roundOff($insurancePlan->pivot->price);
        } else {
            $percentage = $insurancePlan->pivot->price ?? 0;
        }
    }

    /**
     * Render the component view.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view('livewire.travel-insurance-plan');
    }

    public function toggleInsurancePlan($id) {}

    /**
     * Update the traveller count and reset room quantities.
     *
     * @param  string  $type
     * @param  mixed|null  $id
     * @return void
     */
    #[On('update-traveller-count')]
    public function updateTravellerCount(string $type, mixed $id = null): void
    {
        if ($type === 'add') {
            $this->travellerCount++;
        } else {
            $this->travellerCount--;
        }
    }
}
