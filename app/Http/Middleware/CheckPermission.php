<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission  // <-- Agrega este parámetro
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        // 1. Obtener el usuario autenticado
        $user = $request->user();

        // Si no hay usuario, denegar acceso. Esto es una capa de seguridad extra,
        // ya que este middleware debe estar detrás de 'auth:sanctum'.
        if (!$user) {
            return response()->json(['message' => 'Acceso denegado: Usuario no autenticado.'], 401);
        }

        // 2. Cargar el perfil del usuario (asumiendo una relación 'profile' en el modelo User)
        // Y validar que el perfil exista.
        $profile = $user->profile;

        if (!$profile) {
            return response()->json(['message' => 'Acceso denegado: Perfil de usuario no encontrado.'], 403);
        }

        // 3. Cargar los permisos desde la base de datos
        // Asumiendo que la columna 'permissions' en la tabla de perfiles es de tipo JSON.
        // `json_decode` convertirá la cadena JSON en un array de PHP.
        // $userPermissions = json_decode($profile->permissions, true) ?? [];
        $userPermissions = $profile->permissions ?? [];
        
        // --- LÍNEAS DE DEPURACIÓN TEMPORAL ---
        // Log::info('--- DEBUG DE PERMISOS ---');
        // Log::info('Permiso requerido: ' . $permission);
        // Log::info('Permisos del usuario: ' . json_encode($userPermissions));

        // 4. Verificar si el permiso requerido existe en el array de permisos del usuario
        if (!in_array($permission, $userPermissions)) {
            // Si el permiso no está, devolver una respuesta 403 (Forbidden)
            return response()->json(['message' => 'Acceso denegado: No tiene los permisos necesarios.'], 403);
        }

        // 5. El usuario tiene el permiso, continuar con el siguiente middleware o controlador
        return $next($request);
    }
}