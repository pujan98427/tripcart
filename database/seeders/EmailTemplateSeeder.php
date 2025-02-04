<?php

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $globalEmailTemplates = [
            [
                'type' => 'admin',
                'name' => 'Tour Booked',
                'subject' => 'New Tour order has been received for {tour_name}',
                'body' => "<p>Dear Admin,</p><p><br></p><p>A new tour booking has been made on your website. The booking details are listed below:</p><p><br></p>{booking_details}<p><br></p><p>Please click here to view the booking details on your dashboard.</p><p><br></p><p>Thank You,</p>",
                'is_scheduled' => false,
                'trigger' => 'booking',
                'trigger_timing' => 'after',
                'trigger_duration' => 1,
                'trigger_unit' => 'minute',
                'is_active' => true,
                'is_default' => true,
            ],
            [
                'type' => 'admin',
                'name' => 'Payment Pending',
                'subject' => 'Payment Pending for {tour_name}',
                'body' => "<p>Dear Admin,</p><p><br></p><p>The tour payment is pending. The booking details are as follows:</p><p><br></p>{booking_details}<p><br></p><p>Please click here to view the booking details on your dashboard.</p><p><br></p><p>Thank You,</p>",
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
                'name' => 'Booking Confirmation',
                'subject' => 'Your Tour Booking is Confirmed {tour_name}',
                'body' => "<p>Dear {customer_first_name},</p><p><br></p><p>Congratulations! You have successfully booked the tour, {tour_name}. We're thrilled to have you join us for this exciting adventure. Your booking information is listed below::</p><p><br></p>{booking_details}<p><br></p><p>Please keep this information handy for your records. If you have any questions or need further assistance, feel free to reply to this email.</p><p><br></p><p>We look forward to providing you with an unforgettable experience.</p><p><br></p><p>Warm regards,</p><p>{site_name} Team</p>",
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
                'name' => 'Payment Pending',
                'subject' => 'Action Required: Complete Your Payment for {tour_name}',
                'body' => "<p>Thank you for booking the tour, {tour_name}.We're excited to have you join us!</p><p><br></p><p>Your booking information is listed below::</p><p><br></p>{booking_details}<p><br></p><p>However, we noticed that your payment is still pending. Please complete the payment as soon as possible to confirm your booking.</p><p><br></p><p>Click here to complete the payment.</p><p><br></p><p>If you have any questions or need assistance with the payment process, feel free to reply to this email. We're here to help!</p><p><br></p><p>Warm regards,</p><p>{site_name} Team</p>",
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
                'name' => 'Tour Reminder',
                'subject' => 'Upcoming Tour Reminder: {tour_name}',
                'body' => "<p>Dear {customer_first_name},</p><p><br></p><p>We hope you're as excited as we are for your upcoming tour, {tour_name}! This is a friendly reminder that your adventure is just around the corner.</p><p><br></p><p>Here are the details of your booking:</p></p><p><br></p>{booking_details}<p><br></p><p>Please ensure you arrive at the meeting point at least 15 minutes before the start time</p><p><br></p><p>If you have any questions or need assistance with the payment process, feel free to reply to this email. We're here to help!</p><p><br></p><p>Looking forward to seeing you soon and making this tour an unforgettable experience.</p><p><br></p><p>Warm regards,</p><p>{site_name} Team</p>",
                'is_scheduled' => true,
                'trigger' => 'booking',
                'trigger_timing' => 'Before Tour Starting Date',
                'trigger_duration' => 1,
                'trigger_unit' => 'minute',
                'is_active' => true,
                'is_default' => false,
            ],
            [
                'type' => 'customer',
                'name' => 'Review Reminder',
                'subject' => 'How Was Your Tour? We’d Love Your Feedback!',
                'body' => "<p>Dear {customer_first_name},</p><p><br></p><p>We hope you had a fantastic time on your recent tour, {tour_name}! Your feedback is very important to us and helps us improve our services.</p><p><br></p><p>Would you mind taking a few moments to share your experience? Your insights will be incredibly valuable to future travellers.</p></p><p><br></p><p>[Leave a Review]</p><p><br></p><p>Thank you for choosing us. We hope to see you again on another adventure soon!</p><p><br></p><p>Warm regards,</p><p>{site_name} Team</p>",
                'is_scheduled' => true,
                'trigger' => 'booking',
                'trigger_timing' => 'After Tour End Date',
                'trigger_duration' => 1,
                'trigger_unit' => 'minute',
                'is_active' => true,
                'is_default' => false,
            ],
            [
                'type' => 'customer',
                'name' => 'Post Tour Email',
                'subject' => 'Thank You for joining us on {tour_name}!',
                'body' => "<p>Dear {customer_first_name},</p><p><br></p><p>We hope you thoroughly enjoyed your recent tour, {tour_name}. It was a pleasure having you with us, and we hope the experience was memorable.</p><p><br></p><p>We'd love to hear about your adventure. Sharing your experience helps us improve and allows other travelers to know what to expect.</p></p><p><br></p><p>[Share your Experience]</p><p><br></p><p>If you have any photos or stories from your tour, feel free to share them with us on social media using the hashtag #{site_name}.</p><p><br></p><p>Thank you for choosing us, and we look forward to welcoming you on another journey soon!</p><p><br></p><p>Warm regards,</p><p>{site_name} Team</p>",
                'is_scheduled' => true,
                'trigger' => 'booking',
                'trigger_timing' => 'After Tour End Date',
                'trigger_duration' => 1,
                'trigger_unit' => 'minute',
                'is_active' => true,
                'is_default' => false,
            ],
        ];
        DB::table('email_sequence_emails')->truncate();;
        foreach(User::where('user_type', UserType::TRAVELADMIN->value)->get() as $user) {
            array_walk($globalEmailTemplates, fn ($email_template) => $user->emailSequenceEmails()->create($email_template));
        }
        $this->call([
            ClientEmailTemplateSeeder::class,
            CustomBookingEmailTemplateSeeder::class
        ]);
    }
}
