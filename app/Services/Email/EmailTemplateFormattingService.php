<?php

namespace App\Services\Email;

use App\Http\Resources\Email\EmailSequenceGlobalResource;
use App\Mail\MasterEmailFormat;
use App\Models\Agency;
use App\Models\CustomPayment\CustomBooking;
use App\Models\CustomPayment\CustomPayment;
use App\Models\EmailIntegration;
use App\Models\EmailSequenceEmail;
use App\Models\EmailSequenceGlobal;
use App\Models\SequenceEntry;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Mailer;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
class EmailTemplateFormattingService
{
    public static function sendFormattedEmail(SequenceEntry $entry): void
    {
        $customer = json_decode($entry?->customer_details);
        if ($resource = $entry->resourceable_type::find($entry->resourceable_id)) {
            $user = User::select(['id', 'first_name', 'last_name', 'email', 'agency_id'])->where('id', $entry->user_id)->first();
            $agency = Agency::where('id', $entry->agency_id)->first();
            if ($emailSequenceGlobal = EmailSequenceGlobal::where('agency_id', $user->agency_id)->first()) {
                $globalEmailSequence = new EmailSequenceGlobalResource($emailSequenceGlobal);
            }else{
                $globalEmailSequence = null;
            }
            $formattedEmailContent = static::getFormattedEmailContent($entry, $user);
            static::fireFormattedEmail($formattedEmailContent, $user, $agency, $customer, $entry, $globalEmailSequence?->resolve());
        }

    }

    private static function replaceEmailKeyWords($user, $sequenceEntryInstance): array
    {
        $clientName = static::resolveClientName($sequenceEntryInstance);
        $booking_details = static::resolveBookingDetails($sequenceEntryInstance);
        if($sequenceEntryInstance->resourceable_type==CustomBooking::class){
            $booking = $sequenceEntryInstance->resourceable_type::find($sequenceEntryInstance->resourceable_id);
        }else if($sequenceEntryInstance->resourceable_type==CustomPayment::class){
            $booking = $sequenceEntryInstance->resourceable_type::find($sequenceEntryInstance->resourceable_id);
        }else{
            $booking = $sequenceEntryInstance->resourceable_type::with([
                'trip',
                'bookingDate',
                'travellers.category',
                'leadTraveller',
                'completedPayment' => fn($q) => $q->with('paymentGateway')
            ])->find($sequenceEntryInstance->resourceable_id);
        }
        $endsOn = $booking_details && isset($booking_details['ends_on'])?$booking_details['ends_on']:null;
        $currency = $booking_details && isset($booking_details['currency'])?$booking_details['currency']:null;
        $extraServiceSum = $booking_details && isset($booking_details['extra_service_sum_amount'])?$booking_details['extra_service_sum_amount']:null;
        $tripRoomSum = $booking_details && isset($booking_details['trip_room_sum_amount'])?($booking_details['trip_room_sum_amount'] ?? null) : null;
        $insuranceAmt = $booking_details && isset($booking_details['insurance_sum_amount'])?($booking_details['insurance_sum_amount'] ?? null) : null;
        $bookingFeeAmount = 0;
        $paymentProcessor = $booking_details && isset($booking_details['payment_processor'])?$booking_details['payment_processor']:null;
        $trip = $booking_details?$booking_details['trip']:null;
        $agency = Agency::where('id', $sequenceEntryInstance->agency_id)->first();
        $bookingFee = $agency->bookingfee;
        $showBookingFee = false;
        $bookingFeeLabel = null;
        if ($bookingFee && $bookingFee->show_booking_fee == true) {
            $showBookingFee = true;
            $bookingFeeLabel = $bookingFee->booking_fee_label;
            $bookingFeeAmount = ceil((int)$booking->booking_fee);
        }
        $fillUpTable = [
            '{tour_name}' => $booking->trip->name,
            '{customer_first_name}' => $clientName['first_name'],
            '{customer_full_name}' => $clientName['full_name'],
            '{customer_last_name}' => $clientName['last_name'],
            '{booking_details}' =>$sequenceEntryInstance->sequenceEmail->type=='admin'?Blade::render(
                'mail.booking_details',
                compact('booking','currency','extraServiceSum','trip','paymentProcessor','endsOn','showBookingFee','bookingFeeLabel','bookingFeeAmount', 'tripRoomSum', 'insuranceAmt')
            ):Blade::render(
                'mail.booking_details_customer',
                compact('booking','currency','extraServiceSum','trip','paymentProcessor','endsOn','showBookingFee','bookingFeeLabel','bookingFeeAmount', 'tripRoomSum', 'insuranceAmt')
            ),
            '{tour_booked_date}' => $booking->created_at->format('j M, Y (D)'),
            '{tour_start_date}' => $booking->starts_at->format('j M, Y (D)'),
            '{tour_end_date}' => $endsOn?Carbon::parse($endsOn)->format('j M, Y (D)'):null,
            '{site_name}' => $agency?$agency->title:'Tripcart',
        ];

        $keyWordsArray = [
            '{tour_name}',
            '{customer_first_name}',
            '{customer_full_name}',
            '{customer_last_name}',
            '{booking_details}',
            '{tour_booked_date}',
            '{tour_start_date}',
            '{tour_end_date}',
            '{site_name}',
        ];

        $keyWordsPlacementArray = [
            $fillUpTable['{tour_name}'] ?? 'Tour Name',
            $fillUpTable['{customer_first_name}'] ?? 'Customer',
            $fillUpTable['{customer_full_name}'] ?? 'Customer Name',
            $fillUpTable['{customer_last_name}'] ?? 'Name',
            $fillUpTable['{booking_details}'] ?? 'Booking Details',
            $fillUpTable['{tour_booked_date}'],
            $fillUpTable['{tour_start_date}'],
            $fillUpTable['{tour_end_date}'],
            $fillUpTable['{site_name}']??'Tripcart',
        ];

        $email = EmailSequenceEmail::where('id', $sequenceEntryInstance->sequence_email_id)->first();

        $formattedSubject = str_replace(
            $keyWordsArray,
            $keyWordsPlacementArray,
            $email->subject
        );

        $formattedBody = str_replace(
            $keyWordsArray,
            $keyWordsPlacementArray,
            $email->body
        );

        $emailBody = str_ireplace('<p><br></p>', '', $formattedBody);

        return ['formattedSubject' => $formattedSubject, 'formattedBody' => $emailBody];
    }

    private static function replaceEmailCustomPaymentKeyWords($sequenceEntryInstance): array
    {
        $clientName = static::resolveClientName($sequenceEntryInstance);
        $booking_details = static::resolveBookingDetails($sequenceEntryInstance);
        $currency = $booking_details?$booking_details['currency']:null;
        $paymentProcessor = $booking_details?$booking_details['payment_processor']:null;
        $bookedAt = $booking_details?$booking_details['booked_at']:null;
        $rate = $booking_details?$booking_details['rate']:null;
        $traveler_size = $booking_details?$booking_details['traveler_size']:null;
        $amount = $booking_details?$booking_details['amount']:null;
        $sequenceEmailType = $booking_details?$booking_details['sequenceEmailType']:null;
        $booking_title = $booking_details?$booking_details['booking_title']:null;
        $order_no = $booking_details?$booking_details['order_no']:null;
        $trip = $booking_details && isset($booking_details['trip'])?$booking_details['trip']:null;
        $travellers = $booking_details?$booking_details['travellers']:null;
        $agency = Agency::find($sequenceEntryInstance->agency_id);
        $user = User::select(['id', 'first_name', 'last_name', 'email', 'agency_id'])->where('id', $sequenceEntryInstance->user_id)->first();
        $fillUpTable = [
            '{customer_first_name}' => $clientName['first_name'],
            '{customer_full_name}' => $clientName['full_name'],
            '{customer_last_name}' => $clientName['last_name'],
            '{booking_title}' => $booking_title,
            '{booking_details}' =>$sequenceEmailType=='admin'?Blade::render(
                'mail.custom_booking_details',
                compact('currency','amount','trip','paymentProcessor','rate','traveler_size','bookedAt','order_no','travellers')
            ):Blade::render(
                'mail.custom_booking_details_customer',
                compact('currency','amount','trip','paymentProcessor','rate','traveler_size','bookedAt','order_no','travellers')
            ),
            '{tour_booked_date}' => $bookedAt,
            '{site_name}' => $agency?$agency->title:'Tripcart',
            '{custom_booking_listing_link}' => config('app.url') . "/bookings/custom-booking",
            '{admin_name}' => $user ? $user->first_name : 'Admin',
        ];

        $keyWordsArray = [
            '{customer_first_name}',
            '{customer_full_name}',
            '{customer_last_name}',
            '{booking_title}',
            '{booking_details}',
            '{tour_booked_date}',
            '{site_name}',
            '{custom_booking_listing_link}',
            '{admin_name}',
        ];

        $keyWordsPlacementArray = [
            $fillUpTable['{customer_first_name}'] ?? 'Customer',
            $fillUpTable['{customer_full_name}'] ?? 'Customer Name',
            $fillUpTable['{customer_last_name}'] ?? 'Name',
            $fillUpTable['{booking_title}'] ?? 'Custom Booking',
            $fillUpTable['{booking_details}'] ?? 'Booking Details',
            $fillUpTable['{tour_booked_date}'],
            $fillUpTable['{site_name}']??'Tripcart',
            $fillUpTable['{custom_booking_listing_link}'],
            $fillUpTable['{admin_name}'],
        ];

        $email = EmailSequenceEmail::where('id', $sequenceEntryInstance->sequence_email_id)->first();

        $formattedSubject = str_replace(
            $keyWordsArray,
            $keyWordsPlacementArray,
            $email->subject
        );

        $formattedBody = str_replace(
            $keyWordsArray,
            $keyWordsPlacementArray,
            $email->body
        );

        $emailBody = str_ireplace('<p><br></p>', '', $formattedBody);

        return ['formattedSubject' => $formattedSubject, 'formattedBody' => $emailBody];
    }

    private static function fireFormattedEmail($formattedEmailContent, $user, $agency, $client, $entry, $emailSequenceGlobal): void
    {
//        $finalModifiedBody = preg_replace_callback('/(<a[^>]*href=["\'])(https?:\/\/[^\s<>\[\]"\']+)([^>]*>.*?<\/a>|\s*["\']>)|https?:\/\/[^\s<>\[\]"\']+/i', function ($matches) use ($entry) {
//            if (str_starts_with($matches[0], '<a')) {
//                // If it's already wrapped in an <a> tag, extract href and inner HTML
//                $href = $matches[2];
//                $innerHTML = strip_tags($matches[0]);
//            } else {
//                // If it's plain link, use the entire URL as both href and inner HTML
//                $href = $matches[0];
//                $innerHTML = htmlspecialchars($matches[0]);
//            }
//
//            return $innerHTML;
//        }, $formattedEmailContent['formattedBody']);
        $finalModifiedBody = $formattedEmailContent['formattedBody'];
        $basic_info = [
            'subject' => $formattedEmailContent['formattedSubject'],
            'body' => $finalModifiedBody,
        ];
        $userIntegration = EmailIntegration::select(['integration_type','sender_name', 'sender_email', 'agency_id'])->where('agency_id', $agency->id)->first();

        $headerText = null;
        $redirectionLink = 'https://tripcart.com';
        $user_name = $user?->first_name . ' ' . $user?->last_name;
        // if ($entry->sequenceEmail->type=='admin') {
        //     $sender_information = [
        //         'user_name' => 'Tripcart',
        //         'to_email' => $user?->email,
        //         'from_email' => 'notifications@ontripcart.com',
        //         'reply_to' => 'support@tripcart.com',
        //         'sender_address'=> 'notifications@ontripcart.com',
        //     ];
        //     $headerImage = 'https://tripcart.com/wp-content/uploads/2024/08/final-logo.png';
        //     $footerNote = "This is an automated email from Tripcart. Please do not reply to this email.";
        // }else{
            $sender_information = [
                'user_name' => $user_name,
                'to_email' => $client?->email,
                'from_email' => 'notifications@ontripcart.com',
                'reply_to' => $userIntegration->sender_email??  $user?->email,
                'sender_address'=> 'notifications@ontripcart.com',
            ];
            $headerImage = $emailSequenceGlobal?$emailSequenceGlobal['image']:null;
            $agency = Agency::where('id', $user->agency_id)->first();
            $headerText = $agency->title;
            $redirectionLink = domainToFullURL($agency->custom_domain ?? $agency->sub_domain);
            $footerNote = $emailSequenceGlobal?$emailSequenceGlobal['footer_note']:null;
        // }
        $email_header_footer_setting = [
            'header_image' => $headerImage,
            'footer_note' => $footerNote,
            'header_text' => $headerText,
            'redirection_link' => $redirectionLink,
        ];
        if ($userIntegration) {
            if ($userIntegration && $userIntegration->integration_type == 'other') {
                $smtpConfig = $agency->smtp;
                $sender_information['from_email'] = $userIntegration->sender_email??  $sender_information['from_email'];
                $sender_information['sender_address'] = $userIntegration->sender_email??  $sender_information['from_email'];
                $sender_information['reply_to'] = $userIntegration->sender_email??  $user?->email;
                $sender_information['user_name'] = $userIntegration->sender_name??  $sender_information['user_name'];
                $encryption = strtolower($smtpConfig->encryption ?? '');
                $isSsl = $encryption === 'ssl';
                $port = isset($smtpConfig->port) ? intval($smtpConfig->port) : ($isSsl ? 465 : 587);
                $smtpTransport = new EsmtpTransport(
                    $smtpConfig->host,
                    $port,
                    $isSsl
                );

                $smtpTransport->setUsername($smtpConfig->username);
                $smtpTransport->setPassword($smtpConfig->password);
            }else{
                // throw new \Exception("Other smtp integration not found");
                $mail_config = config('travel-sass.secondary_smtp_config');
                $sender_information['from_email'] = $userIntegration->sender_email??  $user?->email;
                $sender_information['reply_to'] = $userIntegration->sender_email??  $user?->email;
                $sender_information['user_name'] = $userIntegration->sender_name??  $sender_information['user_name'];
                $encryption = strtolower($mail_config['encryption'] ?? '');
                $isSsl = $encryption === 'ssl';
                $port = isset($mail_config['port']) ? intval($mail_config['port']) : ($isSsl ? 465 : 587);
                $smtpTransport = new EsmtpTransport(
                    $mail_config['host'],
                    $port,
                    $isSsl
                );

                $smtpTransport->setUsername($mail_config['username']);
                $smtpTransport->setPassword($mail_config['password']);
            }
        }
        try {
            if ($userIntegration && $userIntegration->integration_type == 'other') {
                $mailer = new Mailer(
                    'dynamic_smtp',
                    app('view'),
                    $smtpTransport,
                    app('events')
                );
                $mailer->to($sender_information['to_email'])
                ->send(new MasterEmailFormat($email_header_footer_setting, $sender_information, $basic_info));
            }else{
                throw new \Exception("Other smtp integration not found");
            }
        } catch (\Throwable $th) {
            \Log::info($th->getMessage());
        }
    }

    private static function split_name($name): array
    {
        $name = trim($name);
        $last_name = (!str_contains($name, ' ')) ? '' : preg_replace('#.*\s([\w-]*)$#', '$1', $name);
        $first_name = trim(preg_replace('#' . preg_quote($last_name, '#') . '#', '', $name));
        return ['first_name' => $first_name, 'last_name' => $last_name];
    }

    public static function resolveClientName($sequenceEntryInstance): array
    {
        $clientFullName = '';
        $split_name = ['first_name' => '', 'last_name' => ''];

        $decodedClientDetails = json_decode($sequenceEntryInstance->customer_details);

        if (!$decodedClientDetails) {
            $clientFullName = '';
        }

        if (property_exists($decodedClientDetails, 'name')) {
            $clientFullName = $decodedClientDetails->name;
        }

        if ($clientFullName !== '') {
            $split_name = static::split_name($clientFullName);
        }

        return ['full_name' => $clientFullName, 'first_name' => $split_name['first_name'], 'last_name' => $split_name['last_name']];
    }

    public static function resolveBookingDetails($sequenceEntryInstance): array
    {
        $booking_details = [];
        $decodedBookingDetails = json_decode($sequenceEntryInstance->booking_info);

        if (!$decodedBookingDetails) {
            $booking_details = [];
        }
        if (property_exists($decodedBookingDetails, 'payment_processor')) {
            $booking_details['payment_processor'] = $decodedBookingDetails->payment_processor;
        }
        if (property_exists($decodedBookingDetails, 'ends_on')) {
            $booking_details['ends_on'] = $decodedBookingDetails->ends_on;
        }
        if (property_exists($decodedBookingDetails, 'trip')) {
            $booking_details['trip'] = $decodedBookingDetails->trip;
        }
        if (property_exists($decodedBookingDetails, 'traveller_sum_amount')) {
            $booking_details['traveller_sum_amount'] = $decodedBookingDetails->traveller_sum_amount;
        }
        if (property_exists($decodedBookingDetails, 'extra_service_sum_amount')) {
            $booking_details['extra_service_sum_amount'] = $decodedBookingDetails->extra_service_sum_amount;
        }
        if (property_exists($decodedBookingDetails, 'trip_room_sum_amount')) {
            $booking_details['trip_room_sum_amount'] = $decodedBookingDetails->trip_room_sum_amount;
        }
        if (property_exists($decodedBookingDetails, 'insurance_sum_amount')) {
            $booking_details['insurance_sum_amount'] = $decodedBookingDetails->insurance_sum_amount;
        }

        if (property_exists($decodedBookingDetails, 'currency')) {
            $booking_details['currency'] = $decodedBookingDetails->currency;
        }
        if (property_exists($decodedBookingDetails, 'amount')) {
            $booking_details['amount'] = $decodedBookingDetails->amount;
        }
        if (property_exists($decodedBookingDetails, 'status')) {
            $booking_details['status'] = $decodedBookingDetails->status;
        }
        if (property_exists($decodedBookingDetails, 'rate')) {
            $booking_details['rate'] = $decodedBookingDetails->rate;
        }
        if (property_exists($decodedBookingDetails, 'traveler_size')) {
            $booking_details['traveler_size'] = $decodedBookingDetails->traveler_size;
        }
        if (property_exists($decodedBookingDetails, 'booked_at')) {
            $booking_details['booked_at'] = $decodedBookingDetails->booked_at;
        }
        if (property_exists($decodedBookingDetails, 'order_no')) {
            $booking_details['order_no'] = $decodedBookingDetails->order_no;
        }
        if (property_exists($decodedBookingDetails, 'sequenceEmailType')) {
            $booking_details['sequenceEmailType'] = $decodedBookingDetails->sequenceEmailType;
        }
        if (property_exists($decodedBookingDetails, 'booking_title')) {
            $booking_details['booking_title'] = $decodedBookingDetails->booking_title;
        }
        if (property_exists($decodedBookingDetails, 'travellers')) {
            $booking_details['travellers'] = $decodedBookingDetails->travellers;
        }

        return $booking_details;
    }

    /**
     * Used to get the formatted email content in email log for admin and while firing email
     */
    public static function getFormattedEmailContent($entry, $user)
    {
        if($entry->resourceable_type==CustomPayment::class){
            return static::replaceEmailCustomPaymentKeyWords($entry);
        }
        return static::replaceEmailKeyWords($user, $entry);
    }
}
