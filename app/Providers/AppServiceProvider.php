<?php

namespace App\Providers;

use App\Models\Ticket;
use App\Models\TicketVerification;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.app', function ($view): void {
            $view->with('todayTicketCount', Ticket::query()->createdToday()->count());
            $view->with('buktiKurangCount', TicketVerification::query()->where('ada_bukti', false)->count());
        });
    }
}
