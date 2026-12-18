<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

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
        View::composer('layouts.public', function (BladeView $view): void {
            $view->with('siteSetting', SiteSetting::current());
        });

        View::composer('auth.login', function (BladeView $view): void {
            $view->with('siteSetting', SiteSetting::current());
        });

        View::composer(['layouts.admin', 'admin.*'], function (BladeView $view): void {
            $view->with('siteSetting', SiteSetting::current());
            $view->with('unreadMessagesCount', ContactMessage::unread()->count());
        });
    }
}
