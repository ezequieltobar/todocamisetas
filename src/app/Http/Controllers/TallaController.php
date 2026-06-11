<?php

namespace App\Http\Controllers;

use App\Models\Camiseta;
use App\Models\CamisetaTalla;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

class TallaController extends Controller
{
    #[OA\Get(
        path: '/camisetas/{id}/tallas',
        summary: 'Listar tallas de una camiseta',
        tags: ['Tallas'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de tallas obtenida correctamente',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/Talla')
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
    public function index($camisetaId)
    {
        try {
            $camiseta = Camiseta::find($camisetaId);

            if (!$camiseta) {
                return response()->json(['message' => 'Camiseta no encontrada'], 404);
            }

            return response()->json($camiseta->tallas, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener las tallas',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Post(
        path: '/camisetas/{id}/tallas',
        summary: 'Agregar una talla a una camiseta',
        tags: ['Tallas'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['talla'],
                properties: [
                    new OA\Property(property: 'talla', type: 'string', enum: ['S', 'M', 'L', 'XL', 'XXL'], example: 'M')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Talla agregada correctamente',
                content: new OA\JsonContent(ref: '#/components/schemas/Talla')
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
    public function store(Request $request, $camisetaId)
    {
        try {
            $camiseta = Camiseta::find($camisetaId);

            if (!$camiseta) {
                return response()->json(['message' => 'Camiseta no encontrada'], 404);
            }

            $validated = $request->validate([
                'talla' => 'required|string|in:S,M,L,XL,XXL',
            ]);

            DB::beginTransaction();

            $talla = CamisetaTalla::create([
                'camiseta_id' => $camisetaId,
                'talla'       => $validated['talla'],
            ]);

            DB::commit();

            return response()->json($talla, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al agregar la talla',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Put(
        path: '/camisetas/{id}/tallas/{tallaId}',
        summary: 'Actualizar una talla de una camiseta',
        tags: ['Tallas'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'tallaId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['talla'],
                properties: [
                    new OA\Property(property: 'talla', type: 'string', enum: ['S', 'M', 'L', 'XL', 'XXL'], example: 'XL')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Talla actualizada correctamente',
                content: new OA\JsonContent(ref: '#/components/schemas/Talla')
            ),
            new OA\Response(
                response: 404,
                description: 'Camiseta o talla no encontrada',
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
    public function update(Request $request, $camisetaId, $tallaId)
    {
        try {
            $camiseta = Camiseta::find($camisetaId);

            if (!$camiseta) {
                return response()->json(['message' => 'Camiseta no encontrada'], 404);
            }

            $talla = CamisetaTalla::find($tallaId);

            if (!$talla) {
                return response()->json(['message' => 'Talla no encontrada'], 404);
            }

            $validated = $request->validate([
                'talla' => 'required|string|in:S,M,L,XL,XXL',
            ]);

            DB::beginTransaction();
            $talla->update($validated);
            DB::commit();

            return response()->json($talla, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al actualizar la talla',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Delete(
        path: '/camisetas/{id}/tallas/{tallaId}',
        summary: 'Eliminar una talla de una camiseta',
        tags: ['Tallas'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'tallaId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Talla eliminada correctamente',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Talla eliminada correctamente')
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Camiseta o talla no encontrada',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno del servidor',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function destroy($camisetaId, $tallaId)
    {
        try {
            $camiseta = Camiseta::find($camisetaId);

            if (!$camiseta) {
                return response()->json(['message' => 'Camiseta no encontrada'], 404);
            }

            $talla = CamisetaTalla::find($tallaId);

            if (!$talla) {
                return response()->json(['message' => 'Talla no encontrada'], 404);
            }

            DB::beginTransaction();
            $talla->delete();
            DB::commit();

            return response()->json(['message' => 'Talla eliminada correctamente'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al eliminar la talla',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
