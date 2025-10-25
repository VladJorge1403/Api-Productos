<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="API de Productos",
 *     description="Documentación de la API para la gestión de usuarios y productos. Incluye autenticación con Sanctum.",
 *     @OA\Contact(
 *         name="Diego Vladímir Vásquez Jorge",
 *         email="vladimirjorge1403@gmail.com"
 *     )
 * ),
 *
 * @OA\Server(
 *     url="http://127.0.0.1:8000/",
 *     description="Servidor local de desarrollo"
 * ),
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */

class OpenApiController extends Controller
{
    //
}
