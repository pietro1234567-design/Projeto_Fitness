<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFitnessProfessor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('fitness_professor_id')) {
            return redirect()->guest(route('professor.login'));
        }

        return $next($request);
    }
}
