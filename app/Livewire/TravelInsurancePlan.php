<?php

namespace App\Livewire;

use App\Models\TravelInsurance;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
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

    // Insurance plan selection and pricing
    public $selectedInsurancePlan = null;
    public $subtotal = 0;
    public $insuranceTotal = 0;
    public $insurancePricePerTraveler = 0;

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

        // Set default selected plan if available
        if (count($oldData) && isset($oldData['travel_insurance_plan_id'])) {
            $this->selectedInsurancePlan = $oldData['travel_insurance_plan_id'];
        } else {
            // Find the default plan
            $defaultPlan = collect($this->insurancePlans)->firstWhere('pivot.is_default', 1);
            $this->selectedInsurancePlan = $defaultPlan ? $defaultPlan['id'] : null;
        }

        //        $this->calculateInsurancePricing();
    }

    public function pricePerTraveler(TravelInsurance $insurancePlan): float
    {
        if ($insurancePlan->pricing_type === 'fixed') {
            return roundOff($insurancePlan->pivot->price);
        } else {
            $percentage = $insurancePlan->pivot->price ?? 0;
            return roundOff($percentage);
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
     * Select an insurance plan and calculate pricing
     */
    public function selectInsurancePlan($planId)
    {
        $this->selectedInsurancePlan = $planId;
        $this->calculateInsurancePricing();

        $selectedPlan = collect($this->insurancePlans)->firstWhere('id', $this->selectedInsurancePlan);
        $planName = $selectedPlan ? $selectedPlan['title'] : '';

        $this->dispatch('insurance-plan-selected', $planId, $this->insuranceTotal, $this->insurancePricePerTraveler, $planName);
    }

    /**
     * Calculate insurance pricing based on selected plan and current subtotal
     */
    public function calculateInsurancePricing()
    {
        if (!$this->selectedInsurancePlan) {
            $this->insuranceTotal = 0;
            $this->insurancePricePerTraveler = 0;
            return;
        }

        $selectedPlan = collect($this->insurancePlans)->firstWhere('id', $this->selectedInsurancePlan);

        if (!$selectedPlan) {
            $this->insuranceTotal = 0;
            $this->insurancePricePerTraveler = 0;
            return;
        }

        if ($selectedPlan['pricing_type'] === 'fixed') {
            $this->insurancePricePerTraveler = roundOff($selectedPlan['price']);
            $this->insuranceTotal = $this->insurancePricePerTraveler * $this->travellerCount;
        } else {
            // Percentage pricing - calculate based on subtotal
            $percentage = $selectedPlan['percentage'] ?? 0;
            $this->insuranceTotal = roundOff(($this->subtotal * $percentage) / 100);
            $this->insurancePricePerTraveler = $this->travellerCount > 0 ? roundOff($this->insuranceTotal / $this->travellerCount) : 0;
        }
    }

    /**
     * Update subtotal from trip summary
     */
    #[On('update-subtotal-for-insurance')]
    public function updateSubtotal($subtotal)
    {
        $this->subtotal = $subtotal;
        $this->calculateInsurancePricing();

        $selectedPlan = collect($this->insurancePlans)->firstWhere('id', $this->selectedInsurancePlan);
        $planName = $selectedPlan ? $selectedPlan['title'] : '';

        $this->dispatch('insurance-plan-selected', $this->selectedInsurancePlan, $this->insuranceTotal, $this->insurancePricePerTraveler, $planName);
    }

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

        // Recalculate insurance pricing when traveller count changes
        $this->calculateInsurancePricing();

        $selectedPlan = collect($this->insurancePlans)->firstWhere('id', $this->selectedInsurancePlan);
        $planName = $selectedPlan ? $selectedPlan['title'] : '';

        $this->dispatch('insurance-plan-selected', $this->selectedInsurancePlan, $this->insuranceTotal, $this->insurancePricePerTraveler, $planName);
    }
}
