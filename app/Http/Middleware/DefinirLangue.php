<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;

/**
 * Choisit la langue de l'interface : français (par défaut) ou arabe.
 * Le choix est gardé dans un cookie. L'espace d'administration reste en français.
 */
class DefinirLangue
{
    public const LANGUES = ['fr', 'ar'];

    public function handle(Request $request, Closure $next)
    {
        $langue = $request->cookie('langue');
        if (!in_array($langue, self::LANGUES, true) || $request->is('admin', 'admin/*')) {
            $langue = 'fr';
        }

        app()->setLocale($langue);
        Carbon::setLocale($langue);

        return $next($request);
    }
}
