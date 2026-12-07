<?php

namespace App\Providers;

use App\Models\Booking;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Paginator::defaultView('partials.pagination');

        View::composer(['partials.navbar', 'partials.admin-nav'], function($view) {
            $user = auth()->user();
            $view->with('jumlahMenunggu', $user?->isAdmin()
                ? Booking::menunggu()->where('tanggal', '>=', today()->toDateString())->count()
                : 0);
        });
    }
}
