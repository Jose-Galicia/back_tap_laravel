<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Exports\GenericExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class ProductoController extends Controller
{

    public function exportExcel()
    {
        $productos = Producto::all()->toArray();
        $headings = [
            'Código',
            'Nombre',
            'Marca',
            'Precio',
            'Fecha de Creación',
        ];

        $export = new GenericExport($productos, $headings);

        return Excel::download($export, 'productos.xlsx');
    }

    public function exportPdf()
    {
        // Obtener todos los productos de la base de datos
        $productos = Producto::all();
        
        // Cargar la vista Blade 'pdf.productos' con los datos
        $pdf = PDF::loadView('pdf.productos', compact('productos'));

        // Descargar el archivo PDF con un nombre específico
        return $pdf->download('productos.pdf');
    }

    public function index()
    {
        // Obtener todos los productos y devolverlos en formato JSON
        $productos = Producto::all();
        return response()->json($productos);
    }

    public function getProductById($id){
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        return response()->json($producto);
    }

    public function store(Request $request)
    {
        // 1. Validar los datos de entrada
        //Esta validación espera exactamente tres campos: nombre, marca y precio
        $validator = Validator::make($request->all(), [
            'nombre' => 'required',
            'marca' => 'required',
            'precio' => 'required|numeric|max:999',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        // 2. Crear el nuevo producto
        $producto = new Producto();
        $producto->codigo = uniqid(); // Genera un código único
        $producto->nombre = $request->nombre;
        $producto->marca = $request->marca;
        $producto->precio = $request->precio;
        $producto->fecha_creacion = now();
        $producto->save();

        return response()->json(['message' => 'Producto creado con éxito', 'data' => $producto], 201);
    }

    public function update(Request $request, $id)
    {
        // 1. Validar los datos de entrada
        ////Si se quiere permitir la actualizacion de un producto de forma completa
        // $validator = Validator::make($request->all(), [
        //     'nombre' => 'required',
        //     'marca' => 'required',
        //     'precio' => 'required|numeric|max:999',
        // ]);

        //Si se quiere permitir la actualizacion de un producto de forma parcial
        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|required',
            'marca' => 'sometimes|required',
            'precio' => 'sometimes|required|numeric|max:999',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        // 2. Actualizar el producto
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        // Definir los campos que se quieren actualizar
        // $producto->nombre = $request->nombre;
        // $producto->marca = $request->marca;
        // $producto->precio = $request->precio;
        // $producto->save();

        // 4. Actualizar solo los campos presentes en la petición
        $producto->update($request->all());

        return response()->json(['message' => 'Producto actualizado con éxito', 'data' => $producto], 200);
    }

    public function deleteProduct($id)
    {
        // 1. Obtener el producto
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        // 2. Eliminar el producto
        $producto->delete();

        return response()->json(['message' => 'Producto eliminado con éxito'], 200);
    }
}