<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active) {
            return $this->forbidden($request, 'Your account is inactive or unauthenticated.');
        }

        if (! $user->hasPermission($permission)) {
            return $this->forbidden($request, 'You do not have permission to perform this action.');
        }

        return $next($request);
    }

    private function forbidden(Request $request, string $message): Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['message' => $message], 403);
        }

        abort(403, $message);
    }
}
