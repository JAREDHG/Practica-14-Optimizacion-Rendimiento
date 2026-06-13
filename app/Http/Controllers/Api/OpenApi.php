<?php

namespace App\Http\Controllers\Api;

/**
 * @OA\Info(
 * version="1.0.0",
 * title="Mi Tienda Online API",
 * description="API REST para gestión de tienda Vue + Laravel"
 * )
 * @OA\SecurityScheme(
 * securityScheme="bearerAuth",
 * type="http",
 * scheme="bearer",
 * bearerFormat="sanctum-token"
 * )
 */
class OpenApi
{
}