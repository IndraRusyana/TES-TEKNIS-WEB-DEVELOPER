<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckStaticToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if ($token !== 'testtoken123') {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Unauthorized',
                ],
                401,
            ); // Sesuai source: 18
        }

        return $next($request);
    }
}
