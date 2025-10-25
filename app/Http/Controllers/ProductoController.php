<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use OpenApi\Annotations as OA;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductoController extends Controller
{
    /** 
     * 
     */
    /**
     * @OA\Get(
     *     path="/api/productos",
     *     summary="Obtener lista de productos",
     *     description="Devuelve todos los productos registrados en la base de datos.",
     *     tags={"Productos"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Lista de productos obtenida correctamente",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Lista de productos."),
     *             @OA\Property(
     *                 property="datos",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="nombre", type="string", example="Hot Wheels Camaro SS"),
     *                     @OA\Property(property="descripcion", type="string", example="Edición limitada color rojo"),
     *                     @OA\Property(property="precio", type="number", format="float", example=15.99),
     *                     @OA\Property(property="created_at", type="string", example="2025-10-15 14:30:00"),
     *                     @OA\Property(property="updated_at", type="string", example="2025-10-15 14:30:00")
     *                 )
     *             )
     *         )
     *     )
     * )
     */

    public function index()
    {
        //
        $productos = Producto::all();

        if ($productos->isEmpty()) {
            return response()->json([
                'message' => 'No hay productos registrados.',
                'datos' => [],
            ], 200);
        }

        return response()->json([
            'message' => 'Listado de Productos.',
            'datos' => $productos,
        ], 200);
    }


    public function create()
    {
        //
    }

    /**
     * @OA\Post(
     *     path="/api/productos",
     *     summary="Registrar un nuevo producto",
     *     description="Crea un nuevo producto en la base de datos con nombre, descripción y precio.",
     *     tags={"Productos"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nombre","precio"},
     *             @OA\Property(property="nombre", type="string", example="Hot Wheels Mustang GT"),
     *             @OA\Property(property="descripcion", type="string", example="Modelo de colección con llantas metálicas"),
     *             @OA\Property(property="precio", type="number", format="float", example=12.50)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Producto creado correctamente",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Producto creado correctamente"),
     *             @OA\Property(property="producto", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="nombre", type="string", example="Hot Wheels Mustang GT"),
     *                 @OA\Property(property="descripcion", type="string", example="Modelo de colección con llantas metálicas"),
     *                 @OA\Property(property="precio", type="number", format="float", example=12.50),
     *                 @OA\Property(property="created_at", type="string", example="2025-10-15 14:30:00"),
     *                 @OA\Property(property="updated_at", type="string", example="2025-10-15 14:30:00")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Error de validación",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="El nombre del producto es obligatorio.")
     *         )
     *     )
     * )
     */

    public function store(Request $request)
    {
        $rules = [
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
        ];

        $messages = [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.string' => 'El nombre del producto debe ser una cadena de texto.',
            'nombre.max' => 'El nombre del producto no debe exceder los 255 caracteres.',

            'precio.required' => 'El precio del producto es obligatorio.',
            'precio.numeric' => 'El precio del producto debe ser un número.',
            'precio.min' => 'El precio del producto no puede ser negativo.',

            'descripcion.string' => 'La descripción del producto debe ser una cadena de texto.',
            'descripcion.max' => 'La descripción del producto no debe exceder los 1000 caracteres.',
        ];

        $request->validate($rules, $messages);

        $producto = Producto::create($request->all());

        return response()->json(
            [
                'message' => 'Producto creado correctamente',
                'producto' => $producto
            ],
            201
        );
    }

    /**
     * @OA\Get(
     *     path="/api/productos/{id}",
     *     summary="Obtener un producto por ID",
     *     description="Devuelve la información de un producto específico por su identificador.",
     *     tags={"Productos"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID del producto",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Producto obtenido correctamente",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="nombre", type="string", example="Hot Wheels Camaro SS"),
     *             @OA\Property(property="descripcion", type="string", example="Edición limitada color rojo"),
     *             @OA\Property(property="precio", type="number", format="float", example=15.99),
     *             @OA\Property(property="created_at", type="string", example="2025-10-15 14:30:00"),
     *             @OA\Property(property="updated_at", type="string", example="2025-10-15 14:30:00")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Producto no encontrado",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Producto no encontrado")
     *         )
     *     )
     * )
     */

    public function show(string $id)
    {
        //
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }
        return response()->json($producto);
    }

    public function edit(string $id)
    {
        //
    }

    /**
     * @OA\Put(
     *     path="/api/productos/{id}",
     *     summary="Actualizar un producto existente",
     *     description="Permite modificar los datos de un producto existente por su ID.",
     *     tags={"Productos"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID del producto",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="nombre", type="string", example="Hot Wheels Camaro SS actualizado"),
     *             @OA\Property(property="descripcion", type="string", example="Versión 2025 con pintura especial"),
     *             @OA\Property(property="precio", type="number", format="float", example=17.99)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Producto actualizado correctamente",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Producto actualizado correctamente"),
     *             @OA\Property(property="producto", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="nombre", type="string", example="Hot Wheels Camaro SS actualizado"),
     *                 @OA\Property(property="descripcion", type="string", example="Versión 2025 con pintura especial"),
     *                 @OA\Property(property="precio", type="number", format="float", example=17.99),
     *                 @OA\Property(property="created_at", type="string", example="2025-10-15 14:30:00"),
     *                 @OA\Property(property="updated_at", type="string", example="2025-10-17 10:15:00")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Producto no encontrado",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Producto no encontrado")
     *         )
     *     )
     * )
     */

    public function update(Request $request, string $id)
    {
        //
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'descripcion' => 'sometimes|nullable|string',
            'precio' => 'sometimes|required|numeric|min:0',
        ]);

        $producto->update($request->all());

        return response()->json(
            [
                'message' => 'Producto actualizado correctamente',
                'producto' => $producto
            ]
        );
    }

    /**
     * @OA\Delete(
     *     path="/api/productos/{id}",
     *     summary="Eliminar un producto",
     *     description="Elimina un producto existente de la base de datos por su ID.",
     *     tags={"Productos"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID del producto",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Producto eliminado correctamente",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Producto eliminado correctamente")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Producto no encontrado",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Producto no encontrado")
     *         )
     *     )
     * )
     */

    public function destroy(string $id)
    {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $producto->delete();

        return response()->json(['message' => 'Producto eliminado correctamente']);
    }

    /**
     * @OA\Get(
     *     path="/api/productos/pdf",
     *     summary="Generar PDF con el listado de productos",
     *     description="Genera y muestra un PDF con el listado de productos y el total de registros en la base de datos.",
     *     tags={"Productos"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="PDF generado correctamente",
     *         @OA\MediaType(
     *             mediaType="application/pdf"
     *         )
     *     )
     * )
     */

    public function generarPDF()
    {
        $productos = Producto::all();
        $total = $productos->count();

        $pdf = Pdf::loadView('pdf.productos', compact('productos', 'total'))
            ->setPaper('a4', 'portrait');

        // Mostrar el PDF directamente en el navegador
        return $pdf->stream('productos.pdf');
    }
}
