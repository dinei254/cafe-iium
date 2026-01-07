<?php

namespace App\Http\Middleware;

use App\Models\Cafeteria;
use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureVendorHasCafeteria
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'vendor') {
            $hasCafeteria = Cafeteria::where('user_id', Auth::id())->exists();

            if (!$hasCafeteria && !$request->routeIs('vendor.cafeteria.create', 'vendor.cafeteria.store')) {
                return redirect()->route('vendor.cafeteria.create');
            }
        }

        return $next($request);
    }
}
