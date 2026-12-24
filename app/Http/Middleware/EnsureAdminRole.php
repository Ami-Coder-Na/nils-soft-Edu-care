<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('admin_logged_in') === true) {
            return $next($request);
        }

        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('admin.login');
        }

        if (! $user->is_active || ! in_array($user->role, ['super', 'admin', 'editor'], true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized.'], 403);
            }

            abort(403, 'আপনার এই প্যানেলে প্রবেশের অনুমতি নেই।');
        }

        return $next($request);
    }
}
