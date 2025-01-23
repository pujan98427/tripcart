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
            if ($user->id == $user->agency->user_id) {
                return true;
            }
            return false;
        });
        VerifyEmail::toMailUsing(
            function ($notifiable, $url) {
                return (new MailMessage)
                    ->subject("Verify Your " . config('app.name', 'Tripcart') . " Account")
                    ->markdown('mail.user-registered-email', [
                        'notifiable' => $notifiable,
                        'url' => $url
                    ]);
            }
        );
    }
}
