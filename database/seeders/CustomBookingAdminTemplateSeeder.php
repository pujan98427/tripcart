<?php

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomBookingAdminTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $globalAdminTemplate = [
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
        ];

        foreach (Agency::all() as $agency) {
            $globalAdminTemplate['user_id'] = $agency->user_id;
            $agency->emailSequenceEmails()->updateOrCreate(['type' => $globalAdminTemplate['type'], 'name' => $globalAdminTemplate['name'], 'agency_id' => $agency->id], $globalAdminTemplate);
        }
    }
}
