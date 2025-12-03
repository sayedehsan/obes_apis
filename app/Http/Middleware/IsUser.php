<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsUser
{
    public function handle(Request $request, Closure $next)
    {
        //dd($request->user());
        if ($request->user() && $request->user()->role === 'user') {
            return $next($request);
        }
        return response()->json(['error' => 'Unauthorized Not User'], 403);
    }
}
