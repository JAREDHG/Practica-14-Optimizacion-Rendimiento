<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * @OA\Info(
 * version="1.0.0",
 * title="Mi Tienda Online API",
 * description="API REST para gestión de tienda Vue + Laravel",
 * @OA\Contact(email="admin@tienda.com")
 * )
 * @OA\SecurityScheme(
 * securityScheme="bearerAuth",
 * type="http",
 * scheme="bearer",
 * bearerFormat="sanctum-token"
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests; 
}