<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApotekerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/loginadmin');
        }

        $user = Auth::user();
        
        // Allow both admin and apoteker
        if ($user->role === 'admin' || $user->role === 'apoteker') {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}
