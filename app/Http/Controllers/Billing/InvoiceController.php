<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\AgencySubscription;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Services\StripeInvoiceService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Str;

class InvoiceController extends Controller
{
    /**
     * Get the strip invoices.
     *
    */
    public function index()
    {
        $invoices = collect(StripeInvoiceService::all(auth()->user()->invoices()));

        $invoicesWithPlanName = $invoices->map(function ($invoice) {
            $subscription = AgencySubscription::with('plan')->where('invoice', $invoice['id'])->whereHas('plan')->first();
            $invoice['plan_name'] = $subscription->plan->title??'N/A';
            return $invoice;
        });

        return response()->json([
            'invoices' => $invoicesWithPlanName
        ], 200);
    }

    /**
     * Get the individual strip invoice detail.
     *
    */
    public function show(string $id)
    {
        $invoice = auth()->user()->findInvoice($id);

        if (!$invoice) {
            return response()->json([], 404);
        }

        return response()->json([
            'invoice' => StripeInvoiceService::particular($invoice)
        ], 200);
    }

    /**
     * Convert the invoice to pdf using url-to-pdf package running locally in server instance.
     *
     * @param  string|int  $id
     * @return application/pdf $pdf
     *
    */
    // public function pdf(string $id)
    // {
    //     $stripeInvoice = auth()->user()->findInvoice($id);

    //     if (!$stripeInvoice) {
    //         return response()->json([], 404);
    //     }

    //     $invoice = StripeInvoiceService::particular($stripeInvoice);
    //     $agency = userAgency();
    //     $country = Country::whereId($agency->country_id)->first();
    //     $html = view('stripe.invoice', compact('invoice','agency','country'))->render();

    //     $url = config('travel-sass.pdf_generator_url');
    //     $pdf = Http::withHeaders([
    //         'x-api-key' => config('travel-sass.pdf_generator_key')
    //     ])->post($url, [
    //         'html' => $html,
    //         'emulateScreenMedia' => false,
    //         'goto' => [
    //             'waitUntil' => 'networkidle0'
    //         ],
    //         'pdf' => [
    //             'margin' => [
    //                 'top' => '0.5in',
    //                 'right' => '0.0in',
    //                 'bottom' => '0.5in',
    //                 'left' => '0.0in',
    //             ],
    //             'printBackground' => true,
    //             'scale' => 0.9
    //         ],
    //         'viewport' => [
    //             'width' => 925
    //         ]
    //     ]);

    //     return response($pdf)->header('Content-Type', 'application/pdf');
    // }

    /**
     * Get the upcoming payment information to user about the agency's invoice detail.
     *
    */
    public function upcoming()
    {
        $upcomingInvoice = auth()->user()->upcomingInvoice();
        $subscription = auth()->user()->subscriptions()->where('agency_id', userAgency('id'))->latest()->first();

        if (!$upcomingInvoice) {
            return response()->json([
                'message' => 'No upcoming invoice to show.',
                'active_plan' => $subscription ? ($subscription->stripe_status === 'active' ? Str::of($subscription->name)->replace('annual', 'annually')->headline()->lower()->ucfirst() : 'Free') : 'Free',
                'upcoming' => [
                    'anchor_date' => $subscription ? Carbon::parse($subscription->created_at)->format('M j, Y') : null
                ]
            ], 200);
        }

        return response()->json([
            'upcoming' => StripeInvoiceService::upcoming($upcomingInvoice),
            'active_plan' => $subscription->stripe_status === 'active' ? Str::of($subscription->name)->replace('annual', 'annually')->headline()->lower()->ucfirst() : 'Free'
        ], 200);
    }
}
