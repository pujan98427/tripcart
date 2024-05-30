<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Enums\UserType;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;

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
                    ->subject('Confirm Your Email Address!')
                    ->greeting("Hi $notifiable->name,")
                    ->line("You’re receiving this email because you recently signed up for a Travel Engine account.")
                    ->line('Confirm your email address get started on TravelEngine by clicking the button below.')
                    ->action('Confirm Email Address', $url)
                    ->line('If you did not register on TravelEngine, there’s nothing to worry about - you can safely ignore it.')
                    ->salutation('— The Travel Engine team');
            }
        );


    }
}
