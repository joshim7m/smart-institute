<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    /**
     * Gate admin-panel routes by the authenticated user's user_type.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $type): Response
    {
        $user = $request->user();

        $allowed = match ($type) {
            'admin' => in_array($user?->user_type, ['admin', 'manager']),
            'manager' => $user?->user_type === 'manager',
            'trainer' => $user?->user_type === 'trainer',
            default => false,
        };

        abort_unless($allowed, 403, 'You do not have permission to access this area.');

        return $next($request);
    }
}
