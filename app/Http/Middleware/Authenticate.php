<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo($request)
{
    if (!$request->expectsJson()) {
        // Rediriger vers /admin/login si l’URL contient "admin"
        if ($request->is('admin/*')) {
            return route('admin.login');
        }

        // Sinon vers la page de login par défaut
        return route('login');
    }
}

}
