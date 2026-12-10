<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrganizer
{
    public function handle(Request $request, Closure $next): Response
    {
        $staff = $request->user('staff');

        if (! $staff || ! $staff->isOrganizer()) {
            abort(403, 'Organizer access required. Door staff accounts can only perform check-in and view attendees.');
        }

        return $next($request);
    }
}
