<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Manda os endereços antigos (www e o domínio padrão da Vercel) para o
 * domínio principal com 301, preservando caminho e query string.
 * Deploys de preview da Vercel usam outros hosts e não são afetados.
 */
class RedirectToCanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $canonical = config('site.canonical_host');
        $host = strtolower($request->getHost());

        if ($canonical && in_array($host, config('site.redirect_hosts', []), true)) {
            return redirect()->away('https://'.$canonical.$request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
