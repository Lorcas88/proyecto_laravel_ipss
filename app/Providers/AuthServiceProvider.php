<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;

// use Illuminate\Auth\Notifications\VerifyEmail;
// use Illuminate\Foundation\Application;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
// use Illuminate\Notifications\Messages\MailMessage;
// use Illuminate\Support\Facades\App;
// use Illuminate\Support\Facades\Auth;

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
        // VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
        //     App::setLocale($notifiable->locale ?? config('app.locale'));

        //     return (new MailMessage)
        //         ->subject(__('notifications.subject'))
        //         ->greeting(__('notifications.greeting'))
        //         ->line(__('notifications.line_1'))
        //         ->action(__('notifications.action'), $url)
        //         ->line(__('notifications.line_2'))
        //         ->salutation(__('notifications.salutation'));
        // });

        // Auth::extend('jwt', function (Application $app, string $name, array $config) {
        //     // Return an instance of Illuminate\Contracts\Auth\Guard...
 
        //     return new JwtGuard(Auth::createUserProvider($config['provider']));
        // });
    }
}
