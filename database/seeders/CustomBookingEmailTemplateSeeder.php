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
                'subject' => 'New booking has been made for {booking_title}',
                'body' => "<p>Dear Admin,</p><p><br></p><p>A new booking has been made on your website. The booking details are listed below:</p><p><br></p>{booking_details}<p><br></p><p>Please click here to view the booking details on your dashboard.</p><p><br></p><p>Thank You,</p>",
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
                'subject' => 'Your Booking is Confirmed {booking_title}',
                'body' => "<p>Dear {customer_first_name},</p><p><br></p><p>Congratulations! You have successfully booked, {booking_title}. We're thrilled to have you join us for this exciting adventure. Your booking information is listed below::</p><p><br></p>{booking_details}<p><br></p><p>Please keep this information handy for your records. If you have any questions or need further assistance, feel free to reply to this email.</p><p><br></p><p>We look forward to providing you with an unforgettable experience.</p><p><br></p><p>Warm regards,</p><p>{site_name} Team</p>",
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
