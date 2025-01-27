<?php

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomBookingEmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $globalEmailTemplates = [
            [
                'type' => 'admin',
                'name' => 'Custom Booking Confirmation',
                'subject' => 'Someone just booked your {booking_title} package!',
                'body' => "<p>Dear Admin,</p><p><br></p><p>Hurray! A new booking has been made on your website from one of the custom payment links that you created. Please click the link below to access the full details of the booking:</p><p><br></p>{booking_details}<p><br></p><p>If you have any questions, please contact our customer support by creating a support ticket or email us at support@tripcart.com.</p><p><br></p><p>Thank You</p>",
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
        foreach(User::where('user_type', UserType::TRAVELADMIN->value)->get() as $user) {
            foreach($globalEmailTemplates as $emailTemplate){
                $user->emailSequenceEmails()->updateOrCreate(['type'=>$emailTemplate['type'], 'name'=>$emailTemplate['name'], 'agency_id'=>$user->agency_id],$emailTemplate);
            }
        }
    }
}
