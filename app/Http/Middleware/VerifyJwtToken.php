<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

// Se encarga de verificar el token JWT y autenticar al usuario en la sesión de Laravel
class VerifyJwtToken
{
    /**
     * Define una clave secreta para firmar los JWT.
     * DEBES CAMBIAR ESTO POR LA MISMA CLAVE QUE EN TU UserController.
     */
    private function getJWTKey(): string
    {
        return env('JWT_SECRET_KEY', 'default_fallback_key');
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['message' => 'Token no proporcionado'], 401);
        }

        try {
            $key = $this->getJWTKey();
            // Decodifica el token. Si no es válido, lanzará una excepción.
            $decoded = JWT::decode($token, new Key($key, 'HS256'));

            // Buscar el usuario por el ID del token
            $user = User::find($decoded->sub);
            
            if (!$user) {
                return response()->json(['message' => 'Usuario no encontrado'], 404);
            }
            
            // Autenticar al usuario en la sesión de Laravel
            Auth::login($user);

        } catch (Exception $e) {
            return response()->json(['message' => 'Token inválido o expirado'], 401);
        }

        return $next($request);
    }
}
