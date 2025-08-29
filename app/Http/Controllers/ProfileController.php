<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use App\Exports\GenericExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class ProfileController extends Controller
{

    public function exportExcel()
    {
        $profiles = Profile::all()->toArray();
        $headings = [
            'ID',
            'Nombre',
            'Permisos',
            'Fecha de Creación',
            'Fecha de Actualización',
        ];

        $export = new GenericExport($profiles, $headings);

        return Excel::download($export, 'perfiles.xlsx');
    }

    public function exportPdf()
    {
        // Obtener todos los perfiles de la base de datos
        $profiles = Profile::all();

        // Cargar la vista Blade 'pdf.perfiles' con los datos
        $pdf = PDF::loadView('pdf.perfiles', compact('profiles'));

        // Descargar el archivo PDF con un nombre específico
        return $pdf->download('perfiles.pdf');
    }

    /**
     * Obtiene una lista de todos los perfiles.
     */
    public function index()
    {
        $profiles = Profile::all()->map(function ($profile) {
            return [
                '_id' => $profile->_id, // ← Fuerza la inclusión del _id
                'name' => $profile->name,
                'permissions' => $profile->permissions,
                'created_at' => $profile->created_at,
                'updated_at' => $profile->updated_at
            ];
        });
        
        return response()->json($profiles, 200);
    }

    /**
     * Crea un nuevo perfil.
     */
    public function store(Request $request)
    {
        // Valida los datos de la solicitud
        $request->validate([
            'name' => 'required|string|max:255|unique:profiles,name',
            'permissions' => 'required|array',
            'permissions.*' => 'string'
        ]);

        $profile = Profile::create([
            'name' => $request->name,
            'permissions' => $request->permissions
        ]);

        return response()->json([
            'message' => 'Profile created successfully',
            'profile' => $profile
        ], 201);
    }

    /**
     * Obtiene los detalles de un perfil específico.
     */
    public function show($id)
    {
        $profile = Profile::find($id);

        if (!$profile) {
            return response()->json(['message' => 'Profile not found'], 404);
        }

        return response()->json($profile, 200);
    }

    /**
     * Actualiza un perfil existente.
     */
    public function update(Request $request, $id)
    {
        $profile = Profile::find($id);

        if (!$profile) {
            return response()->json(['message' => 'Profile not found'], 404);
        }

        // Valida los datos de la solicitud
        $request->validate([
            'name' => 'required|string|max:255|unique:profiles,name,' . $profile->id,
            'permissions' => 'required|array',
            'permissions.*' => 'string'
        ]);

        $profile->update([
            'name' => $request->name,
            'permissions' => $request->permissions
        ]);

        return response()->json([
            'message' => 'Profile updated successfully',
            'profile' => $profile
        ], 200);
    }

    /**
     * Elimina un perfil.
     */
    public function destroy($id)
    {
        $profile = Profile::find($id);

        if (!$profile) {
            return response()->json(['message' => 'Profile not found'], 404);
        }

        $profile->delete();

        return response()->json(['message' => 'Profile deleted successfully'], 200);
    }
}
