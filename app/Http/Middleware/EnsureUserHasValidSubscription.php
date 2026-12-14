<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasValidSubscription
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('subscription.enforcement', false)) {
            return $next($request);
        }

        $user = $request->user();
        if ($user !== null && ! $user->abonnement_actif) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Abonnement expiré ou non activé.',
                    'code' => 'ABONNEMENT_EXPIRE',
                ], 403);
            }

            abort(403, 'Abonnement expiré ou non activé.');
        }

        return $next($request);
    }
}
