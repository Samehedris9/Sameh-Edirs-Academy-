<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountType
{
    public function handle(Request $request, Closure $next, string ...$types): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->isActive() || ! in_array($user->account_type->value, $types, true)) {
            return response()->json([
                'message' => __('auth.forbidden'),
                'code' => 'forbidden',
            ], 403);
        }

        return $next($request);
    }
}
