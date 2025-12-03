<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
class IsDoctor
{
    public function handle(Request $request, Closure $next)
    {
        //dd($request->user());
        if ($request->user() && $request->user()->role === 'doctor') {
            return $next($request);
        }
        return response()->json(['error' => 'Unauthorized Not doctor'], 403);
    }
}
