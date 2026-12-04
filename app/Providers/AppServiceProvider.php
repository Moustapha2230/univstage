<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Candidature;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        View::composer('*', function ($view) {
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






