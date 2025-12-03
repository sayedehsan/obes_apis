<?php
//https://www.youtube.com/watch?v=sKmGn9Am-t4

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Gate;

class MyRestrictedDocsAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('production'))
        {
         return $next($request);
        }
        // Get the Authenticated User
        $user = $request->user();

        //check the user's email is allowed or not
        if (in_array($user->email, ['ahoque707@gmail.com'])) {
            return $next($request);
        }
        //deny access
        abort(403);
    }
}
