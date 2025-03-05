<?php

namespace Database\Seeders;

use App\Models\Agency;
use Illuminate\Database\Seeder;

class CustomBookingAdminTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $globalAdminTemplate = [
            [
                'type' => 'admin',
                'name' => 'Custom Booking Confirmation',
                'subject' => '{customer_full_name} made the payment for {booking_title}',
                'body' => "<p>Dear {admin_name},</p><p><br></p><p>Hurray, a new payment has deposited for <strong>{booking_title}</strong>.</p><p><br></p><p>Here's the booking summary:</p>{booking_details}<p><br></p><a href={custom_booking_listing_link}>View Booking Details</a><p><br></p><p>Best regards,</p><p>Tripcart Team</p>",
                'is_scheduled' => false,
                'trigger' => 'booking',
                'trigger_timing' => 'after',
                'trigger_duration' => 1,
                'trigger_unit' => 'minute',
                'is_active' => true,
                'is_default' => true,
            ],
            [
                'type' => 'customer',
                'name' => 'Custom Booking Confirmation',
                'subject' => 'This is your booking confirmation for {booking_title}!',
                'body' => "<p>Dear {customer_first_name},</p><p><br></p><p>Congratulations! Your booking for {booking_title} is successful. We are excited to have you on this incredible adventure. Your full booking information is listed below:</p><p><br></p>{booking_details}<p><br></p><p>Please save this information into your records to be shown in the future. If you have any further questions or need assistance, feel free to reply to this email.</p><p><br></p><p>We look forward to providing you with an unforgettable experience.</p><p><br></p><p>See you soon,</p><p>{site_name} Team</p>",
                'is_scheduled' => false,
                'trigger' => 'booking',
                'trigger_timing' => 'after',
                'trigger_duration' => 1,
                'trigger_unit' => 'minute',
                'is_active' => true,
                'is_default' => true,
            ]
        ];

        foreach (Agency::all() as $agency) {
            foreach ($globalAdminTemplate as $template) {
                $template['user_id'] = $agency->user_id;
                $agency->emailSequenceEmails()->updateOrCreate(['type' => $template['type'], 'name' => $template['name'], 'agency_id' => $agency->id], $template);
            }
        }
        $this->call([
            EmailSequenceSlugGeneratorSeeder::class,
        ]);
    }
}
