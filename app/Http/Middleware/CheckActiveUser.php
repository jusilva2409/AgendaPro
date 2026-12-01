<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica se o usuário está logado e não está ativo
        if (Auth::check() && !Auth::user()->active) {

            // Faz logout
            Auth::logout();

            // Invalida a sessão
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Redireciona para o login com mensagem de erro
            return redirect()->route('login')->with(
                'error',
                'Sua conta ainda não foi ativada pelo administrador.'
            );
        }

        return $next($request);
    }
}