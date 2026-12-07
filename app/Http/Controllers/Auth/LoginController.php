<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class LoginController extends Controller implements HasMiddleware
{
    use AuthenticatesUsers;

    protected $redirectTo = '/ruangan';

    public static function middleware(): array
    {
        return [
            new Middleware('guest', except: ['logout']),
            new Middleware('auth', only: ['logout']),
        ];
    }

    protected function authenticated(Request $request, $user)
    {
        $sapaan = __('pesan.selamat_datang', ['nama' => strtok($user->name, ' ')]);

        if($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('success', $sapaan);
        }

        return redirect()->intended(route('ruangan.index'))->with('success', $sapaan);
    }

    protected function loggedOut(Request $request)
    {
        return redirect()->route('home')->with('success', __('pesan.sudah_keluar'));
    }
}
