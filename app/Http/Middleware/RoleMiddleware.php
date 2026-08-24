<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Cek login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Jika role tidak sesuai
        if ($user->role !== $role) {

            switch ($user->role) {

                case 'supervisor':
                    return redirect()->route('supervisor.dashboard');

                case 'foreman':
                    return redirect()->route('foreman.dashboard');

                case 'operator':
                    return redirect()->route('operator.dashboard');

                case 'manager_ppc':
                    return redirect()->route('manager.dashboard');

                default:
                    abort(403, 'Anda tidak memiliki hak akses.');
            }
        }

        return $next($request);
    }
}