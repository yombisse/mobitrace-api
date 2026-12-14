<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsNotSuspended
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('subscription.enforcement', false)) {
            return $next($request);
        }

        $user = $request->user();
        if ($user !== null && $user->est_suspendu) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Compte suspendu.',
                    'code' => 'COMPTE_SUSPENDU',
                ], 403);
            }

            abort(403, 'Compte suspendu.');
        }

        return $next($request);
    }
}
