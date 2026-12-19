<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lets only people of the given gender open a section, e.g. "gender:female".
 */
class EnsureGender
{
    public function handle(Request $request, Closure $next, string $gender): Response
    {
        abort_unless($request->user()?->gender === $gender, 404);

        return $next($request);
    }
}
