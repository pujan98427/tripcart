<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Enums\UserType;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\HtmlString;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::before(function ($user, $ability) {
            return $user->getUserType() == UserType::TRAVELADMIN->value;
        });
        VerifyEmail::toMailUsing(
            function ($notifiable, $url) {
                return (new MailMessage)
                    ->from('notifications@travelengine.com', 'Travel Engine')
                    ->subject('Verify Your TripCart Account')
                    ->greeting("Hello $notifiable->first_name,")
                    ->line("Welcome to TripCart! We're excited to have you join our community of travel enthusiasts and professionals.")
                    ->line('To complete your registration and activate your account, please verify your email address by clicking the link below:')
                    ->action('Confirm Email Address', $url)
                    ->line('This link will be valid for 24 hours. After this period, you will need to request a new verification link.')
                    ->line('If you have any questions or need assistance, our support team is here to help. Reach out to us at support@tripcart.com.')
                    ->salutation(new HtmlString("Best Regards,<br/> <strong>".config('app.name', 'TripCart')."</strong>"));
            }
        );
    }
}
