<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Customizing the Reset URL
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            // This is the URL the user will click in the email.
            // In a real app, this points to your Frontend: http://localhost:3000/reset-password?token=...
            return config('app.url')."/api/reset-password-test?token=$token&email={$notifiable->getEmailForPasswordReset()}";
        });
    }
}
