<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;


class CheckUserSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('id')) {
            return redirect('/login');
        }

        return $next($request);
    }
}
