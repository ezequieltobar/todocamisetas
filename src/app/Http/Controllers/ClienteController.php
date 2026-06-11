<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

class ClienteController extends Controller
{
    #[OA\Get(
        path: '/clientes',
        summary: 'Listar todos los clientes',
        tags: ['Clientes'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de clientes obtenida correctamente',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/Cliente')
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
            $clientes = Cliente::all();
            return response()->json($clientes, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener los clientes',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Get(
        path: '/clientes/{id}',
        summary: 'Obtener un cliente por ID',
        tags: ['Clientes'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Cliente encontrado',
                content: new OA\JsonContent(ref: '#/components/schemas/Cliente')
            ),
            new OA\Response(
                response: 404,
                description: 'Cliente no encontrado',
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
            $cliente = Cliente::find($id);

            if (!$cliente) {
                return response()->json(['message' => 'Cliente no encontrado'], 404);
            }

            return response()->json($cliente, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener el cliente',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Post(
        path: '/clientes',
        summary: 'Crear un nuevo cliente',
        tags: ['Clientes'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['nombre_comercial', 'rut', 'direccion', 'categoria', 'contacto_nombre', 'contacto_email'],
                properties: [
                    new OA\Property(property: 'nombre_comercial', type: 'string', example: '90minutos'),
                    new OA\Property(property: 'rut', type: 'string', example: '76.123.456-7'),
                    new OA\Property(property: 'direccion', type: 'string', example: 'Providencia, Santiago'),
                    new OA\Property(property: 'categoria', type: 'string', enum: ['Regular', 'Preferencial'], example: 'Preferencial'),
                    new OA\Property(property: 'contacto_nombre', type: 'string', example: 'Juan Pérez'),
                    new OA\Property(property: 'contacto_email', type: 'string', example: 'juan@90minutos.cl'),
                    new OA\Property(property: 'porcentaje_oferta', type: 'number', example: 15),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Cliente creado correctamente',
                content: new OA\JsonContent(ref: '#/components/schemas/Cliente')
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
            'nombre_comercial'  => 'required|string',
            'rut'               => 'required|string|unique:clientes,rut',
            'direccion'         => 'required|string',
            'categoria'         => 'required|in:Regular,Preferencial',
            'contacto_nombre'   => 'required|string',
            'contacto_email'    => 'required|email',
            'porcentaje_oferta' => 'nullable|numeric|min:0|max:100',
        ]);

        try {
            DB::beginTransaction();
            $cliente = Cliente::create($validated);
            DB::commit();
            return response()->json($cliente, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al crear el cliente',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Put(
        path: '/clientes/{id}',
        summary: 'Actualizar un cliente',
        tags: ['Clientes'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'nombre_comercial', type: 'string', example: '90minutos Updated'),
                    new OA\Property(property: 'porcentaje_oferta', type: 'number', example: 20),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Cliente actualizado correctamente',
                content: new OA\JsonContent(ref: '#/components/schemas/Cliente')
            ),
            new OA\Response(
                response: 404,
                description: 'Cliente no encontrado',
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
            $cliente = Cliente::find($id);

            if (!$cliente) {
                return response()->json(['message' => 'Cliente no encontrado'], 404);
            }

            $validated = $request->validate([
                'nombre_comercial'  => 'sometimes|string',
                'rut'               => 'sometimes|string|unique:clientes,rut,' . $id,
                'direccion'         => 'sometimes|string',
                'categoria'         => 'sometimes|in:Regular,Preferencial',
                'contacto_nombre'   => 'sometimes|string',
                'contacto_email'    => 'sometimes|email',
                'porcentaje_oferta' => 'nullable|numeric|min:0|max:100',
            ]);

            DB::beginTransaction();
            $cliente->update($validated);
            DB::commit();

            return response()->json($cliente, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al actualizar el cliente',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Delete(
        path: '/clientes/{id}',
        summary: 'Desactivar un cliente',
        tags: ['Clientes'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Cliente desactivado correctamente',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Cliente desactivado correctamente')
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'El cliente ya está inactivo',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 404,
                description: 'Cliente no encontrado',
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
            $cliente = Cliente::find($id);

            if (!$cliente) {
                return response()->json(['message' => 'Cliente no encontrado'], 404);
            }

            if (!$cliente->activo) {
                return response()->json(['message' => 'El cliente ya está inactivo'], 400);
            }

            DB::beginTransaction();
            $cliente->update(['activo' => false]);
            DB::commit();

            return response()->json(['message' => 'Cliente desactivado correctamente'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al desactivar el cliente',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
