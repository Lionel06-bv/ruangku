<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileIsComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        if(!$request->user()->profilLengkap()) {
            session(['url.intended' => $request->fullUrl()]);

            return redirect()->route('profil.edit')->with('warning', __('pesan.profil_belum_lengkap'));
        }

        return $next($request);
    }
}
