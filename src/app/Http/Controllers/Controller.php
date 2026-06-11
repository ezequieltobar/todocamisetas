<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "TodoCamisetas API",
    version: "1.0.0",
    description: "API RESTful para gestión de inventario y clientes de TodoCamisetas. Empresa mayorista de camisetas de fútbol fundada en Santiago, Chile.",
    contact: new OA\Contact(email: "admin@todocamisetas.cl")
)]
#[OA\Server(
    url: "http://localhost:8000/api",
    description: "Servidor local"
)]
#[OA\Schema(
    schema: "Talla",
    properties: [
        new OA\Property(property: "id", type: "integer", example: 1),
        new OA\Property(property: "camiseta_id", type: "integer", example: 1),
        new OA\Property(property: "talla", type: "string", enum: ["S", "M", "L", "XL", "XXL"], example: "M"),
        new OA\Property(property: "created_at", type: "string", example: "2025-01-01T00:00:00Z"),
        new OA\Property(property: "updated_at", type: "string", example: "2025-01-01T00:00:00Z"),
    ]
)]
#[OA\Schema(
    schema: "Camiseta",
    properties: [
        new OA\Property(property: "id", type: "integer", example: 1),
        new OA\Property(property: "titulo", type: "string", example: "Camiseta Local 2025 - Selección Chilena"),
        new OA\Property(property: "club", type: "string", example: "Selección Chilena"),
        new OA\Property(property: "pais", type: "string", example: "Chile"),
        new OA\Property(property: "tipo", type: "string", example: "Local"),
        new OA\Property(property: "color", type: "string", example: "Rojo y Azul"),
        new OA\Property(property: "precio", type: "number", example: 45000),
        new OA\Property(property: "precio_oferta", type: "number", example: 38000),
        new OA\Property(property: "detalles", type: "string", example: "Edición aniversario 2025"),
        new OA\Property(property: "codigo_producto", type: "string", example: "SCL2025L"),
        new OA\Property(property: "tallas", type: "array", items: new OA\Items(ref: "#/components/schemas/Talla")),
        new OA\Property(property: "created_at", type: "string", example: "2025-01-01T00:00:00Z"),
        new OA\Property(property: "updated_at", type: "string", example: "2025-01-01T00:00:00Z"),
    ]
)]
#[OA\Schema(
    schema: "Cliente",
    properties: [
        new OA\Property(property: "id", type: "integer", example: 1),
        new OA\Property(property: "nombre_comercial", type: "string", example: "90minutos"),
        new OA\Property(property: "rut", type: "string", example: "76.123.456-7"),
        new OA\Property(property: "direccion", type: "string", example: "Providencia, Santiago"),
        new OA\Property(property: "categoria", type: "string", enum: ["Regular", "Preferencial"], example: "Preferencial"),
        new OA\Property(property: "contacto_nombre", type: "string", example: "Juan Pérez"),
        new OA\Property(property: "contacto_email", type: "string", example: "juan@90minutos.cl"),
        new OA\Property(property: "porcentaje_oferta", type: "number", example: 15),
        new OA\Property(property: "activo", type: "boolean", example: true),
        new OA\Property(property: "created_at", type: "string", example: "2025-01-01T00:00:00Z"),
        new OA\Property(property: "updated_at", type: "string", example: "2025-01-01T00:00:00Z"),
    ]
)]
#[OA\Schema(
    schema: "Error",
    properties: [
        new OA\Property(property: "message", type: "string", example: "Recurso no encontrado"),
    ]
)]
#[OA\Schema(
    schema: "PrecioFinal",
    properties: [
        new OA\Property(property: "camiseta", type: "string", example: "Camiseta Local 2025 - Selección Chilena"),
        new OA\Property(property: "club", type: "string", example: "Selección Chilena"),
        new OA\Property(property: "tallas", type: "array", items: new OA\Items(ref: "#/components/schemas/Talla")),
        new OA\Property(property: "precio_base", type: "number", example: 45000),
        new OA\Property(property: "precio_oferta", type: "number", example: 38000),
        new OA\Property(property: "cliente", type: "string", example: "90minutos"),
        new OA\Property(property: "categoria", type: "string", example: "Preferencial"),
        new OA\Property(property: "precio_final", type: "number", example: 38000),
    ]
)]
abstract class Controller
{
    //
}
