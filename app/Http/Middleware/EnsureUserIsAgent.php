<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAgent
{
    /**
     * Intercepta requisições para rotas exclusivas do painel técnico.
     * Verifica se o usuário autenticado possui role === 'agent'.
     * Libera a requisição ou retorna HTTP 403 Forbidden.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAgent()) {
            abort(403, 'Acesso restrito a técnicos.');
        }

        return $next($request);
    }
}
