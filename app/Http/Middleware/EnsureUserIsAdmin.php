<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if(!$request->user()?->isAdmin()) {
            return redirect()->route('home')->with('error', __('pesan.khusus_admin'));
        }

        return $next($request);
    }
}
