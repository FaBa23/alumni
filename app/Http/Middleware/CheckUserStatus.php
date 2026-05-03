<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         if (Auth::check()) {

            $user = Auth::user();

            if ($user->role === 'admin') {
                return $next($request);
            }

            if ($user->status !== 'active') {
                Auth::logout();

                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Akun belum diverifikasi admin'
                    ]);
            }
        }

        return $next($request);
    }
}
