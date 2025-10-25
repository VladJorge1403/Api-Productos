<?php


namespace Tests\Feature;


use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Support\Str;


class ProductoTest extends TestCase
{
    use WithFaker;


    protected $usuario;
    protected $token;


    protected function setUp(): void
    {
        parent::setUp();


        // CONSULTAR UN USUARIO EXISTENTE en lugar de crear uno nuevo
        $this->usuario = User::first();


        if (!$this->usuario) {
            // Si no hay usuarios, crear uno (solo como fallback)
            $this->usuario = User::factory()->create();
            dump("⚠ No se encontraron usuarios existentes. Se creó uno temporal.");
        } else {
            dump("✅ Usuario existente encontrado: {$this->usuario->email}");
        }


        // Crear token para el usuario
        $this->token = $this->usuario->createToken('test-token')->plainTextToken;

        dump("=== SETUP COMPLETADO ===");
        dump("Usuario: {$this->usuario->email}");
        dump("ID Usuario: {$this->usuario->id}");
        dump("Token generado exitosamente");
    }

    protected function solicitudAutenticada($metodo, $ruta, $datos = [])
    {
        return $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->json($metodo, $ruta, $datos);
    }

    /**
     * Test: Puede crear un nuevo producto en la BD real
     */
    public function test_puede_crear_producto_real()
    {
        // dump("=== TEST: CREAR PRODUCTO REAL ===");
        // dump("Usuario autenticado: {$this->usuario->email}");

        $totalAntes = Producto::count();
        dump("Productos en BD antes de crear: " . $totalAntes);

        $datosProducto = [
            'nombre' => 'Nuevo Producto Real ' . Str::random(5),
            'descripcion' => 'Este producto se guardará en la BD real',
            'precio' => 198.99,
        ];

        dump("Creando producto con datos:");
        dump(" - Nombre: " . $datosProducto['nombre']);
        dump(" - Precio: $" . $datosProducto['precio']);
        dump(" - Descripción: " . $datosProducto['descripcion']);

        $respuesta = $this->solicitudAutenticada('POST', '/api/productos', $datosProducto);

        dump("Status de respuesta: " . $respuesta->status());

        $respuesta->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'producto' => [
                    'id',
                    'nombre',
                    'descripcion',
                    'precio',
                    'created_at',
                    'updated_at'
                ]
            ])
            ->assertJson([
                'message' => 'Producto creado correctamente',
                'producto' => [
                    'nombre' => $datosProducto['nombre'],
                    'precio' => $datosProducto['precio'],
                    'descripcion' => $datosProducto['descripcion']
                ]
            ]);


        // Verificar que se guardó en la BD real
        $this->assertDatabaseHas('productos', [
            'nombre' => $datosProducto['nombre']
        ]);


        $totalDespues = Producto::count();
        dump("Productos en BD después de crear: " . $totalDespues);
        dump("Incremento: " . ($totalDespues - $totalAntes));


        $productoCreado = $respuesta->json()['producto'];
        dump("✅ Producto creado exitosamente en la BD real:");
        dump(" - ID: " . $productoCreado['id']);
        dump(" - Nombre: " . $productoCreado['nombre']);
        dump(" - Precio: $" . $productoCreado['precio']);
        dump(" - Creado: " . $productoCreado['created_at']);


        // Mostrar el producto recién creado desde la BD
        $productoEnBD = Producto::find($productoCreado['id']);
        dump("✅ Confirmación desde BD - Producto encontrado:");
        dump(" - ID: " . $productoEnBD->id);
        dump(" - Nombre: " . $productoEnBD->nombre);
        dump(" - Precio: $" . $productoEnBD->precio);
    }


    /**
     * Test: Puede listar productos existentes de la BD real
     */
    public function test_puede_listar_productos_reales()
    {
        dump("=== TEST: LISTAR PRODUCTOS REALES ===");
        dump("Usuario autenticado: {$this->usuario->email}");


        $totalEnBD = Producto::count();
        dump("Total de productos en BD: " . $totalEnBD);


        $respuesta = $this->solicitudAutenticada('GET', '/api/productos');


        dump("Status de respuesta: " . $respuesta->status());


        $respuesta->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'datos' => [
                    '*' => ['id', 'nombre', 'descripcion', 'precio', 'created_at', 'updated_at']
                ]
            ]);


        $datosRespuesta = $respuesta->json();
        $productosObtenidos = count($datosRespuesta['datos']);


        dump("Productos obtenidos de la API: " . $productosObtenidos);
        dump("Mensaje: " . $datosRespuesta['message']);


        if ($productosObtenidos > 0) {
            dump("Primeros 3 productos de la BD real:");
            for ($i = 0; $i < min(3, $productosObtenidos); $i++) {
                $producto = $datosRespuesta['datos'][$i];
                dump(" - ID: {$producto['id']} | {$producto['nombre']} - \${$producto['precio']}");
            }
        }


        dump("✅ Listar productos reales funciona correctamente");
    }
}
