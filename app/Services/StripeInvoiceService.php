<?php

namespace App\Services;

use Laravel\Cashier\Invoice;
use Illuminate\Support\Collection;
use Laravel\Cashier\Cashier;
use App\Models\Country;
use Carbon\Carbon;

class StripeInvoiceService
{
    public static function all(Collection $invoices): array
    {
        $formattedInvoice = [];
        foreach ($invoices as $invoice) {
            $formattedInvoice[] = [
                'id' => $invoice->id,
                'number' => $invoice->number,
                'date' => $invoice->date()->toFormattedDateString(),
                'total' => $invoice->total(),
                'status' => $invoice->status
            ];
        }
        return $formattedInvoice;
    }

    public static function particular(Invoice $invoice): array
    {
        // dd($invoice->lines->data[0]->tax_amounts);
        return [
            'id' => $invoice->number,
            'email' => $invoice->customer_email,
            'company' => $invoice->customer_name,
            'issued_at' => $invoice->date()->toFormattedDateString(),
            'billing_address' => [
                'line' => $invoice->customer_address->line1 ?? '',
                'city' => $invoice->customer_address->city ?? '',
                'state' => $invoice->customer_address->state ?? '',
                'postal_code' => $invoice->customer_address->postal_code ?? '',
                'country' => $invoice->customer_address->country ?? ''
            ],
            'plan' => [
                'title' => $invoice->lines->data[0]->description,
                'method_type' => $invoice->payment_settings->payment_method_types,
                'unit_price' => Cashier::formatAmount($invoice->lines->data[0]->price->unit_amount, $invoice->currency),
                'subtotal' => Cashier::formatAmount($invoice->lines->data[0]->amount_excluding_tax, $invoice->currency),
                'tax' => Cashier::formatAmount($invoice->lines->data[0]->tax_amounts?array_reduce($invoice->lines->data[0]->tax_amounts, function ($carry, $tax) {
                    $carry += $tax->amount;
                    return $carry;
                }):0, $invoice->currency),
                'discount' => Cashier::formatAmount($invoice->lines->data[0]->discount_amounts?array_reduce($invoice->lines->data[0]->discount_amounts, function ($carry, $discount) {
                    $carry += $discount->amount;
                    return $carry;
                }):0, $invoice->currency),
                'total' => $invoice->total()
            ]
        ];
    }

    public static function particularLatestLazy($user)
    {
        $invoice = $user->invoices()->first();
        $agency = $user->agency;
        $country = Country::whereId($agency->country_id)->first();

        return [
            'id' => $invoice->number,
            'email' => $invoice->customer_email,
            'company' => $user->company_name,
            'issued_at' => $invoice->date()->toFormattedDateString(),
            'billing_address' => [
                'line' => $agency->address1,
                'city' => $agency->city,
                'state' => $agency->state,
                'postal_code' => $agency->zipcode,
                'country' => $country->name
            ],
            'plan' => [
                'title' => $invoice->lines->data[0]->description,
                'method_type' => $invoice->payment_settings->payment_method_types,
                'unit_price' => Cashier::formatAmount($invoice->lines->data[0]->price->unit_amount, $invoice->currency),
                'subtotal' => Cashier::formatAmount($invoice->lines->data[0]->amount_excluding_tax, $invoice->currency),
                'tax' => Cashier::formatAmount(array_reduce($invoice->lines->data[0]->tax_amounts, function ($carry, $tax) {
                    $carry += $tax->amount;
                    return $carry;
                }), $invoice->currency),
                'total' => $invoice->total()
            ]
        ];
    }

    public static function upcoming($invoice): array
    {
        return [
            'anchor_date' => Carbon::createFromTimestamp($invoice->period_start)->format('M j, Y'),
            'next_billing_date' => $invoice->date()->toFormattedDateString(),
            'plan' => [
                'title' => $invoice->lines->data[0]->description,
                'subtotal' => Cashier::formatAmount($invoice->lines->data[0]->amount_excluding_tax, $invoice->currency),
                'tax' => Cashier::formatAmount(array_reduce($invoice->lines->data[0]->tax_amounts, function ($carry, $tax) {
                    $carry += $tax->amount;
                    return $carry;
                }), $invoice->currency),
                'total' => $invoice->total()
            ]
        ];
    }
}
