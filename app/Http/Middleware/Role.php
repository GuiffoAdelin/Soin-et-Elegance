<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    public function handle(Request $request, Closure $next, ...$allowedRoles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Si aucun rôle n'est spécifié dans la route → laisser passer (rare)
        if (empty($allowedRoles)) {
            return $next($request);
        }

        // L'ADMIN a toujours accès à tout (priorité absolue)
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Sinon, vérifier si l'utilisateur a un des rôles autorisés
        foreach ($allowedRoles as $role) {
            if ($user->role === $role) {
                return $next($request);
            }
        }

        // Accès refusé
        abort(403, 'Accès réservé aux rôles : ' . implode(', ', $allowedRoles));
    }
}