<?php

namespace App\Http\Controllers;

use App\Models\Camiseta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

class CamisetaController extends Controller
{
    #[OA\Get(
        path: '/camisetas',
        summary: 'Listar todas las camisetas',
        tags: ['Camisetas'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de camisetas obtenida correctamente',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/Camiseta')
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno del servidor',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function index()
    {
        try {
            $camisetas = Camiseta::with('tallas')->get();
            return response()->json($camisetas, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener las camisetas',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Get(
        path: '/camisetas/{id}',
        summary: 'Obtener una camiseta por ID',
        tags: ['Camisetas'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Camiseta encontrada',
                content: new OA\JsonContent(ref: '#/components/schemas/Camiseta')
            ),
            new OA\Response(
                response: 404,
                description: 'Camiseta no encontrada',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno del servidor',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function show($id)
    {
        try {
            $camiseta = Camiseta::with('tallas')->find($id);

            if (!$camiseta) {
                return response()->json(['message' => 'Camiseta no encontrada'], 404);
            }

            return response()->json($camiseta, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener la camiseta',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Post(
        path: '/camisetas',
        summary: 'Crear una nueva camiseta',
        tags: ['Camisetas'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['titulo', 'club', 'pais', 'tipo', 'color', 'precio', 'codigo_producto'],
                properties: [
                    new OA\Property(property: 'titulo', type: 'string', example: 'Camiseta Local 2025 - Selección Chilena'),
                    new OA\Property(property: 'club', type: 'string', example: 'Selección Chilena'),
                    new OA\Property(property: 'pais', type: 'string', example: 'Chile'),
                    new OA\Property(property: 'tipo', type: 'string', example: 'Local'),
                    new OA\Property(property: 'color', type: 'string', example: 'Rojo y Azul'),
                    new OA\Property(property: 'precio', type: 'number', example: 45000),
                    new OA\Property(property: 'precio_oferta', type: 'number', example: 38000),
                    new OA\Property(property: 'detalles', type: 'string', example: 'Edición aniversario 2025'),
                    new OA\Property(property: 'codigo_producto', type: 'string', example: 'SCL2025L'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Camiseta creada correctamente',
                content: new OA\JsonContent(ref: '#/components/schemas/Camiseta')
            ),
            new OA\Response(
                response: 422,
                description: 'Error de validación',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno del servidor',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo'          => 'required|string',
            'club'            => 'required|string',
            'pais'            => 'required|string',
            'tipo'            => 'required|string',
            'color'           => 'required|string',
            'precio'          => 'required|numeric|min:0',
            'precio_oferta'   => 'nullable|numeric|min:0',
            'detalles'        => 'nullable|string',
            'codigo_producto' => 'required|string|unique:camisetas,codigo_producto',
        ]);

        try {
            DB::beginTransaction();
            $camiseta = Camiseta::create($validated);
            DB::commit();
            return response()->json($camiseta, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al crear la camiseta',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Put(
        path: '/camisetas/{id}',
        summary: 'Actualizar una camiseta',
        tags: ['Camisetas'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'titulo', type: 'string', example: 'Camiseta Actualizada'),
                    new OA\Property(property: 'precio', type: 'number', example: 50000),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Camiseta actualizada correctamente',
                content: new OA\JsonContent(ref: '#/components/schemas/Camiseta')
            ),
            new OA\Response(
                response: 404,
                description: 'Camiseta no encontrada',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 422,
                description: 'Error de validación',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno del servidor',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function update(Request $request, $id)
    {
        try {
            $camiseta = Camiseta::find($id);

            if (!$camiseta) {
                return response()->json(['message' => 'Camiseta no encontrada'], 404);
            }

            $validated = $request->validate([
                'titulo'          => 'sometimes|string',
                'club'            => 'sometimes|string',
                'pais'            => 'sometimes|string',
                'tipo'            => 'sometimes|string',
                'color'           => 'sometimes|string',
                'precio'          => 'sometimes|numeric|min:0',
                'precio_oferta'   => 'nullable|numeric|min:0',
                'detalles'        => 'nullable|string',
                'codigo_producto' => 'sometimes|string|unique:camisetas,codigo_producto,' . $id,
            ]);

            DB::beginTransaction();
            $camiseta->update($validated);
            DB::commit();

            return response()->json($camiseta, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al actualizar la camiseta',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Delete(
        path: '/camisetas/{id}',
        summary: 'Eliminar una camiseta',
        tags: ['Camisetas'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Camiseta eliminada correctamente',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Camiseta eliminada correctamente')
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Camiseta no encontrada',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno del servidor',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function destroy($id)
    {
        try {
            $camiseta = Camiseta::find($id);

            if (!$camiseta) {
                return response()->json(['message' => 'Camiseta no encontrada'], 404);
            }

            DB::beginTransaction();
            $camiseta->delete();
            DB::commit();

            return response()->json(['message' => 'Camiseta eliminada correctamente'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al eliminar la camiseta',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Get(
        path: '/camisetas/{id}/precio/{clienteId}',
        summary: 'Obtener precio final según cliente',
        tags: ['Camisetas'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'clienteId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Precio final calculado correctamente',
                content: new OA\JsonContent(ref: '#/components/schemas/PrecioFinal')
            ),
            new OA\Response(
                response: 400,
                description: 'Cliente inactivo',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 404,
                description: 'Camiseta o cliente no encontrado',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno del servidor',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function precioFinal($id, $clienteId)
    {
        try {
            $camiseta = Camiseta::with('tallas')->find($id);

            if (!$camiseta) {
                return response()->json(['message' => 'Camiseta no encontrada'], 404);
            }

            $cliente = \App\Models\Cliente::find($clienteId);

            if (!$cliente) {
                return response()->json(['message' => 'Cliente no encontrado'], 404);
            }

            if (!$cliente->activo) {
                return response()->json(['message' => 'Cliente inactivo'], 400);
            }

            if ($cliente->categoria === 'Preferencial' && !is_null($camiseta->precio_oferta)) {
                $precioFinal = $camiseta->precio_oferta;
            } else {
                $precioFinal = $camiseta->precio;
            }

            return response()->json([
                'camiseta'      => $camiseta->titulo,
                'club'          => $camiseta->club,
                'tallas'        => $camiseta->tallas,
                'precio_base'   => $camiseta->precio,
                'precio_oferta' => $camiseta->precio_oferta,
                'cliente'       => $cliente->nombre_comercial,
                'categoria'     => $cliente->categoria,
                'precio_final'  => $precioFinal,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al calcular el precio final',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
