<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\PaymentGateway;
use App\Models\PaymentLabel;
use Illuminate\Database\Seeder;

class PaymentLabelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentGateways = $this->getPaymentGateways();

        foreach ($paymentGateways as $paymentGatewayData) {
            $this->assignPaymentLabelsToAgencies($paymentGatewayData);
        }
    }

    /**
     * Get a list of payment gateways and their labels.
     *
     * @return array
     */
    private function getPaymentGateways(): array
    {
        return [
            ['type' => 'paypal', 'payment_label' => 'Pay with PayPal'],
            ['type' => 'stripe', 'payment_label' => 'Pay by Card'],
            ['type' => 'cybersource', 'payment_label' => 'Credit/Debit Card with Cybersource'],
            ['type' => 'nabil_bank', 'payment_label' => 'Credit/Debit Card with Nabil Bank'],
            ['type' => 'book_now_and_pay_later', 'payment_label' => 'Book Now & Pay Later'],
            ['type' => 'himalayan_bank', 'payment_label' => 'Credit/Debit Card with Himalayan Bank'],
        ];
    }

    /**
     * Assign a payment label to all agencies for a specific payment gateway.
     *
     * @param array $paymentGatewayData
     */
    private function assignPaymentLabelsToAgencies(array $paymentGatewayData): void
    {
        $gateway = $this->findPaymentGateway($paymentGatewayData['type']);

        if ($gateway) {
            $agencies = $this->getAgencies();

            foreach ($agencies as $agencyId) {
                $this->updateOrCreatePaymentLabel($gateway->id, $agencyId, $paymentGatewayData['payment_label']);
            }
        }
    }

    /**
     * Find a payment gateway by its type.
     *
     * @param string $type
     * @return PaymentGateway|null
     */
    private function findPaymentGateway(string $type): ?PaymentGateway
    {
        return PaymentGateway::where('type', $type)->first();
    }

    /**
     * Get a collection of agency IDs, optionally filtered.
     *
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    private function getAgencies(array $filters = []): \Illuminate\Support\Collection
    {
        return Agency::select('id')
                     ->when(!empty($filters), function ($query) use ($filters) {
                         $query->where($filters);
                     })
                     ->pluck('id');
    }

    /**
     * Update or create a payment label for a given payment gateway and agency.
     *
     * @param int $gatewayId
     * @param int $agencyId
     * @param string $paymentLabel
     */
    private function updateOrCreatePaymentLabel(int $gatewayId, int $agencyId, string $paymentLabel): void
    {
        PaymentLabel::updateOrCreate(
            [
                'payment_gateway_id' => $gatewayId,
                'agency_id' => $agencyId,
            ],
            [
                'payment_label' => $paymentLabel,
            ]
        );
    }
}
