<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Exports\GenericExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

// Importaciones necesarias para JWT
use Firebase\JWT\JWT;
use Exception;

class UserController extends Controller
{

    public function exportExcel()
    {
        $users = User::all()->toArray();
        $headings = [
            'Nombre',
            'Email',
            'ID',
            'Fecha de Creación',
        ];

        $export = new GenericExport($users, $headings);

        return Excel::download($export, 'usuarios.xlsx');
    }

    public function exportPdf()
    {
        // Obtener todos los usuarios de la base de datos
        $users = User::all();

        // Cargar la vista Blade 'pdf.usuarios' con los datos
        $pdf = PDF::loadView('pdf.usuarios', compact('users'));

        // Descargar el archivo PDF con un nombre específico
        return $pdf->download('usuarios.pdf');
    }

    /**
     * Define una clave secreta para firmar los JWT.
     * DEBES CAMBIAR ESTO POR UNA CLAVE SEGURA GENERADA POR TI.
     */
    private function getJWTKey(): string
    {
        // Obtiene la clave del archivo .env usando la función env()
        return env('JWT_SECRET_KEY', 'default_fallback_key');
    }

    /**
     * Obtiene todos los usuarios, cargando su perfil asociado.
     */
    public function getUsers()
    {
        // Usa `with('profile')` para cargar la relación del perfil de forma eficiente
        $users = User::with('profile')->get();

        if ($users->isEmpty()) {
            return response()->json(['message' => 'No se encontraron usuarios'], 404);
        }

        return response()->json($users);
    }

    /**
     * Obtiene los detalles de un usuario específico, incluyendo su perfil.
     */
    public function show($id)
    {
        // Usa `with('profile')` para cargar el perfil del usuario
        $user = User::with('profile')->find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        return response()->json($user);
    }

    /**
     * Inicia sesión, genera un token JWT y retorna los permisos del perfil.
     */
    public function login(Request $request)
    {
        // 1. Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        // 2. Autenticar el usuario
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();

            // Carga el perfil del usuario para acceder a sus permisos
            $user->load('profile');

            // 3. Generar un token JWT
            $key = $this->getJWTKey();
            $payload = [
                'iss' => url('/'),
                'aud' => url('/'),
                'iat' => time(),
                'exp' => time() + (60 * 60),
                'sub' => $user->_id,
                'name' => $user->name,
                'email' => $user->email,
            ];
            
            $token = JWT::encode($payload, $key, 'HS256');

            // 4. Devolver la respuesta con el token, el usuario y sus permisos
            return response()->json([
                'message' => 'Login exitoso',
                'user' => $user,
                'token' => $token,
                'permissions' => $user->profile->permissions ?? [], // Retorna los permisos del perfil
            ], 200);
        } else {
            // Credenciales inválidas
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }
    }

    /**
     * Registra un nuevo usuario con un perfil predeterminado.
     */
    public function register(Request $request)
    {
        // 1. Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        try {
            $guestProfileId = '68b0c88670a3f9aefe0a45d3';

            // 2. Crear el nuevo usuario y asignar el ID del perfil por defecto
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'profileId' => $guestProfileId, //Perfil tipo
            ]);
            
            // 3. Generar un token JWT
            $key = $this->getJWTKey();
            $payload = [
                'iss' => url('/'),
                'aud' => url('/'),
                'iat' => time(),
                'exp' => time() + (60 * 60),
                'sub' => $user->_id,
                'name' => $user->name,
                'email' => $user->email,
            ];
            
            $token = JWT::encode($payload, $key, 'HS256');

            // 4. Devolver la respuesta con el token y el usuario
            return response()->json(['message' => 'Usuario creado con éxito', 'user' => $user, 'token' => $token], 201);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Hubo un error al registrar el usuario o generar el token.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crea un nuevo usuario con un perfil específico (usado en la gestión de usuarios).
     */
    public function addUser(Request $request)
    {
        // 1. Validar los datos de entrada, incluyendo el profileId
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'profileId' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        try {
            // 2. Crear el nuevo usuario
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'profileId' => $request->profileId,
            ]);

            // 3. Devolver la respuesta con el usuario
            return response()->json(['message' => 'Usuario creado con éxito', 'user' => $user], 201);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Hubo un error al registrar el usuario.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualiza un usuario existente, incluyendo su perfil.
     */
    public function update(Request $request, $id)
    {
        try {
            // 1. Buscar el usuario por ID
            $user = User::findOrFail($id);

            // 2. Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required|email|unique:users,email,' . $user->_id,
                'password' => 'nullable|min:8',
                'profileId' => 'nullable|string' // Agrega la validación para profileId
            ]);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 400);
            }

            // 3. Actualizar los datos del usuario, incluyendo el profileId
            $user->name = $request->name;
            $user->email = $request->email;
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->profileId = $request->profileId; // Asigna el profileId
            $user->save();

            // 4. Devolver la respuesta con el usuario actualizado
            return response()->json(['message' => 'Usuario actualizado con éxito', 'user' => $user], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Hubo un error al actualizar el usuario.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteUser($id)
    {
        try {
            // Buscar el usuario por ID
            $user = User::findOrFail($id);

            if (!$user) {
                return response()->json(['message' => 'Usuario no encontrado'], 404);
            }

            // Eliminar el usuario
            $user->delete();

            // Devolver la respuesta
            return response()->json(['message' => 'Usuario eliminado con éxito'], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Hubo un error al eliminar el usuario.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getImage($filename)
    {
        $path = storage_path('app/public/profile_images/' . $filename);
        
        if (!File::exists($path)) {
            abort(404);
        }

        $file = File::get($path);
        $type = File::mimeType($path);

        return response($file, 200)->header('Content-Type', $type);
    }

    public function uploadProfileImage(Request $request, string $id){
        
        // 1. Validar la solicitud para asegurar que el archivo es una imagen válida.
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Límite de 2MB
        ]);

        // 2. Obtener el usuario autenticado
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        if ($user->profile_image) {
            Storage::disk('public')->delete($user->profile_image);
        }

        // 3. Almacenar la nueva imagen en el disco 'public' dentro del directorio 'profile_images'.
        $path = $request->file('image')->store('profile_images', 'public');

        // 4. Actualizar el campo 'profile_image' del usuario con la nueva ruta.
        $user->profile_image = $path;
        $user->save();

        // 5. Devolver una respuesta exitosa con la URL de la imagen.
        return response()->json([
            'message' => 'Imagen de perfil cargada con éxito.',
            'image_url' => Storage::url($path),
        ], 200);
    }

    public function deleteProfileImage(string $id)
    {
        try {
            // 1. Buscar el usuario
            $user = User::findOrFail($id);

            if (!$user) {
                return response()->json(['message' => 'Usuario no encontrado'], 404);
            }

            // 2. Verificar si tiene imagen de perfil
            if (!$user->profile_image) {
                return response()->json(['message' => 'El usuario no tiene imagen de perfil'], 400);
            }

            // 3. Eliminar la imagen del storage
            if (Storage::disk('public')->exists($user->profile_image)) {
                Storage::disk('public')->delete($user->profile_image);
            }

            // 4. Limpiar el campo en la base de datos
            $user->profile_image = null;
            $user->save();

            // 5. Devolver respuesta exitosa
            return response()->json([
                'message' => 'Imagen de perfil eliminada con éxito',
                'user' => $user
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Hubo un error al eliminar la imagen de perfil',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
