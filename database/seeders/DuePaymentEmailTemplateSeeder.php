<?php

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Seeder;

class DuePaymentEmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $globalEmailTemplates = [
            [
                'type' => 'customer',
                'slug' => 'due-payment-reminder',
                'name' => 'Due Payment Reminder',
                'subject' => 'Your Payment is Due Soon',
                'body' => "<p>Dear {customer_first_name},</p><p><br></p><p>This is a friendly reminder that your payment for {tour_name} is due on {payment_due_date}. To avoid any interruptions, please complete your payment at your earliest convenience.</p><p><br></p><p>You can make the payment here by login to your account.</p><p><br></p><p>{account_login}</p><p><br></p><p>If you have any questions, feel free to reach out.</p><p><br></p><p>Warm regards,</p><p>{site_name} Team</p>",
                'is_scheduled' => false,
                'trigger' => 'booking',
                'trigger_timing' => 'after',
                'trigger_duration' => 7,
                'trigger_unit' => 'day',
                'is_active' => true,
                'is_default' => true,
            ]
        ];
        foreach(User::where('user_type', UserType::TRAVELADMIN->value)->get() as $user) {
            foreach($globalEmailTemplates as $emailTemplate){
                $user->emailSequenceEmails()->updateOrCreate(['type'=>$emailTemplate['type'], 'slug'=>$emailTemplate['slug'], 'agency_id'=>$user->agency_id],$emailTemplate);
            }
        }
    }
}
