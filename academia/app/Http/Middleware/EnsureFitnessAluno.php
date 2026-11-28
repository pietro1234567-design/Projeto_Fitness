<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFitnessAluno
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('fitness_aluno_id')) {
            return redirect()->guest(route('aluno.login'));
        }

        return $next($request);
    }
}
