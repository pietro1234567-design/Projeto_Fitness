<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFitnessAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('fitness_admin_authenticated', false)) {
            return redirect()->guest(route('admin.login'));
        }

        return $next($request);
    }
}
