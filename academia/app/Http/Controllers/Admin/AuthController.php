<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('admin.login', [
            'configured' => filled(config('fitness.admin_password')),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $password = config('fitness.admin_password');

        abort_if(! is_string($password) || $password === '', 503, 'Configure FITNESS_ADMIN_PASSWORD para habilitar o painel.');

        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! hash_equals($password, $validated['password'])) {
            return back()->withErrors(['password' => 'Senha inválida.']);
        }

        $request->session()->regenerate();
        $request->session()->put('fitness_admin_authenticated', true);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget('fitness_admin_authenticated');
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
