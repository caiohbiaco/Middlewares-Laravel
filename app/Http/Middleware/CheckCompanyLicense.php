<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCompanyLicense
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

       
        if (!$user || !$user->company) {
            return response()->json(['error' => 'Usuário sem empresa vinculada.'], 403);
        }

        
        if (!$user->company->is_license_active) {
            return response()->json(['error' => 'Licença expirada.'], 403);
        }

        return $next($request);
    }
}
