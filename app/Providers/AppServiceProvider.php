<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Candidature;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Carbon::setLocale(config('app.locale'));
        Paginator::useBootstrapFive();

        View::composer('layouts.app', function ($view) {
            $candidatureCount = 0;

            if (Auth::check() && Auth::user()->role === 'entreprise') {
                $candidatureCount = Candidature::whereHas('offre', function ($query) {
                    $query->where('entreprise_id', Auth::id());
                })->count();
            }

            $view->with('candidatureCount', $candidatureCount);
        });
    }
}






