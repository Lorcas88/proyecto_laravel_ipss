<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Obtener token desde Header o Session
        $jwt = $request->bearerToken() ?? Session::get('jwt_token');

        if (!$jwt) {
            return $request->expectsJson()
                ? response()->json(['error' => 'JWT faltante'], 401)
                : redirect()->route('login')->with('error', 'Por favor inicia sesión.');
        }

        // Verificar que exista el hash en DB
        $hashed = hash('sha256', $jwt);
        $token = \Laravel\Sanctum\PersonalAccessToken::where('token', $hashed)->first();

        // Si el hash token no existe
        if (!$token) {
            if (! $request->expectsJson()) Session::forget('jwt_token');

            return $request->expectsJson()
                ? response()->json(['error' => 'Token inválido o revocado'], 401)
                : redirect()->route('login')->with('error', 'Token inválido o revocado.');
        }

        try {
            JWT::$leeway = 60; // 1 minute leeway
            $decoded = JWT::decode(
                $jwt,
                new Key(env('JWT_SECRET'), 'HS256')
            );

            // Verificar expiración
            if (isset($decoded->exp) && $decoded->exp < time()) {
                $token->delete();
                if (! $request->expectsJson()) Session::forget('jwt_token');
                
                return request()->expectsJson()
                    ? response()->json(['error' => 'Token expirado'])
                    : redirect()->route('login')->with('error', 'Tu sesión ha expirado.');
            }

            // Pasar datos al request
            // $request->merge(['user' => $decoded->name, 'id' => $decoded->id]);
            $request->merge(['user' => $decoded->name, 'id' => $decoded->sub]);
            // $request->attributes->set('jwt', $decoded);
        } catch (Exception $e) {
            // Si hay error, redirige al login
            // $token->delete();
            if (! $request->expectsJson()) Session::forget('jwt_token');
            
            return request()->expectsJson()
                // ? return response()->json(['error' => 'Token expirado','message' => 'Sesion expirada'], 401);
                ? response()->json(['error' => 'Token inválido', 'details' => $e->getMessage()])
                : redirect()->route('login')->with('error', 'Tu sesión ha expirado.');
        }

        return $next($request);
    }
}
