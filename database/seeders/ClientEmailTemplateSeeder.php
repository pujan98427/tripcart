<?php

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\Agency;
use App\Models\EmailSequenceEmail;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClientEmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            DuePaymentEmailTemplateSeeder::class,
            EmailSequenceSlugGeneratorSeeder::class
        ]);
        $globalEmailTemplates = [
            [
                'type' => 'customer',
                'name' => 'New Account',
                'slug' => 'new-account',
                'subject' => 'Welcome to {company_name}!',
                'body' => "<p>Hello {customer_first_name},</p><p><br></p><p>We are delighted to have you as part of {company_name} and are glad you're on board. Click the link below to get started.</p><p><br></p><p><a href=''>Click here to login to your account</a></p><p><br></p><p>Please explore all our tours and packages to choose from the ones that match your preferences the most.</p><p><br></p><p>If you have any questions or need any assistance, feel free to contact us at @[email].</p><p><br></p><p>We hope you enjoy your experience with us!</p><p><br></p><p>Best regards,</p><p>{company_name} Team</p>",
                'is_scheduled' => true,
                'trigger' => 'account',
                'trigger_timing' => 'New Account Create',
                'trigger_duration' => 1,
                'trigger_unit' => 'minute',
                'is_active' => true,
                'is_default' => true,
            ],
            [
                'type' => 'customer',
                'name' => 'Forgot Password',
                'slug' => 'forgot-password',
                'subject' => 'Password Reset Security Alert!',
                'body' => "<p>Hello {customer_first_name},</p><p><br></p><p>We’ve received a request to change the password for your account. If you initiated this request, please click the link below to reset it:</p><p><br></p><p><a href=''>Click here to reset your password</a></p><p><br></p><p>If you didn’t request a password reset, you can safely ignore this email. Your account remains secure.</p><p><br></p><p>Or if you have any concerns or questions about this, feel free to contact us @[email].</p><p><br></p><p>Best regards,</p><p>{company_name} Team</p>",
                'is_scheduled' => true,
                'trigger' => 'account',
                'trigger_timing' => 'Forget Password',
                'trigger_duration' => 1,
                'trigger_unit' => 'minute',
                'is_active' => true,
                'is_default' => true,
            ],
        ];
        $agencies = Agency::select('id', 'user_id')->get();
        foreach ($agencies as $agency) {
            foreach ($globalEmailTemplates as $template) {
                EmailSequenceEmail::updateOrCreate(['type' => $template['type'], 'slug' => $template['slug'], 'agency_id'=>$agency->id, 'user_id'=>$agency->user_id], $template);
            }
        }        
    }
}
