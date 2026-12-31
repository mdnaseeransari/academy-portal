<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserStatusIsApproved
{
    /**
     * Log out authenticated users whose account status is pending or rejected.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('web')->user();

        if (! $user) {
            return $next($request);
        }

        if ($user->status === 'pending') {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Your account is pending admin approval.',
                ], 403);
            }

            if ($request->routeIs('pending-approval')) {
                return $next($request);
            }

            return redirect()
                ->route('pending-approval')
                ->with('error', 'Your account is pending admin approval.');
        }

        if ($user->status === 'rejected') {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Your registration has been rejected.',
                ], 403);
            }

            if ($request->routeIs('rejected')) {
                return $next($request);
            }

            return redirect()
                ->route('rejected')
                ->with('error', 'Your registration has been rejected.');
        }

        return $next($request);
    }
}
