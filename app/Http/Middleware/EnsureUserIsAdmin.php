<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica se o usuário logado é administrador
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Redireciona usuários sem permissão
        return redirect('/dashboard')->with(
            'error',
            'Acesso negado. Área exclusiva do administrador.'
        );
    }
}