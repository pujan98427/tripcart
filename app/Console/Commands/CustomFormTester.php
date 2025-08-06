<?php

namespace App\Console\Commands;

use App\Mail\CustomForm;
use App\Mail\CustomFormAdmin;
use App\Models\CustomFormSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
class CustomFormTester extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:custom-form-tester';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $customFormSetting = CustomFormSetting::query()->first();
        try {
            $data= [
                'name'=>'John Doe',
                'email'=>'johndoe@gmail.com',
                'subject'=>'Contact Form',
                'message'=>'Hello, I am John Doe. I want to know more about your services.',
            ];
            Mail::to('test@gmail.com')->queue(new CustomForm($customFormSetting, $data));
            $adminNotificationToAddress = json_decode($customFormSetting->admin_notification_to_address, true);
            foreach($adminNotificationToAddress as $address){
                Mail::to($address)->queue(new CustomFormAdmin($customFormSetting, $data));
            }
        } catch (\Exception $exception) {
            Log::channel('mail')->error($exception);
        }
    }
}
