<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as BaseMiddleware;

class CheckMaintenanceMode extends BaseMiddleware
{
    /**
     * The URIs that should be reachable while maintenance mode is enabled.
     *
     * @var array<int, string>
     */
    protected $except = [
        //
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Liste des adresses IP autorisées à voir le site en mode maintenance
        $allowedIps = [
            '85.170.113.155',
            '89.93.70.140',
            '178.21.179.54', // Romy - accès maintenance
            '176.191.78.144', // Bypass maintenance - ajouté le 25 juillet
            '127.0.0.1', // Autoriser le développement local IPv4
            '::1',       // Autoriser le développement local IPv6
        ];

        // Si l'IP du client est dans la liste, on passe au middleware suivant (bypasse la maintenance)
        if (in_array($request->ip(), $allowedIps)) {
            return $next($request);
        }

        // Sinon, on applique le comportement par défaut du mode maintenance
        return parent::handle($request, $next);
    }
}
