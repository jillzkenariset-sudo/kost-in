<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\View::composer('admin.*', function ($view) {
            $readTime = session('admin_notif_read_time');
            
            $bCount = \App\Models\Booking::when($readTime, fn($q) => $q->where('created_at', '>', $readTime))->count();
            $pCount = \App\Models\Payment::when($readTime, fn($q) => $q->where('created_at', '>', $readTime))->count();
            $uCount = \App\Models\User::where('role', 'user')->when($readTime, fn($q) => $q->where('created_at', '>', $readTime))->count();
            $rCount = \App\Models\Review::when($readTime, fn($q) => $q->where('created_at', '>', $readTime))->count();

            $unreadCount = $bCount + $pCount + $uCount + $rCount;
            $view->with('unreadNotifCount', $unreadCount);
        });
    }
}
