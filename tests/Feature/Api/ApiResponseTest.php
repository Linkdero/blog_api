<?php

namespace Tests\Feature\Api;

use App\Http\Responses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class ApiResponseTest extends TestCase
{
    public function test_plain_json_responses_are_wrapped_by_the_global_middleware(): void
    {
        Route::get('/api/_test/getItems', fn (): array => ['id' => 1, 'name' => 'Item']);

        $response = $this->getJson('/api/_test/getItems');

        $response->assertOk()->assertExactJson([
            'status' => 200,
            'message' => 'Respuesta exitosa',
            'data' => ['id' => 1, 'name' => 'Item'],
        ]);
    }

    public function test_created_responses_use_the_default_message_for_their_status(): void
    {
        Route::post('/api/_test/setItem', fn () => response()->json(['id' => 1], 201));

        $response = $this->postJson('/api/_test/setItem');

        $response->assertCreated()->assertExactJson([
            'status' => 201,
            'message' => 'Recurso creado',
            'data' => ['id' => 1],
        ]);
    }

    public function test_responses_built_with_api_response_are_not_wrapped_twice(): void
    {
        Route::get('/api/_test/getCustomItem', fn () => ApiResponse::make(['id' => 1], 200, 'Consulta personalizada'));

        $response = $this->getJson('/api/_test/getCustomItem');

        $response->assertOk()->assertExactJson([
            'status' => 200,
            'message' => 'Consulta personalizada',
            'data' => ['id' => 1],
        ]);
    }

    public function test_validation_errors_use_the_standard_envelope(): void
    {
        Route::post('/api/_test/setItem', function (Request $request): array {
            $request->validate(['name' => ['required']]);

            return ['name' => $request->string('name')->toString()];
        });

        $response = $this->postJson('/api/_test/setItem', []);

        $response->assertUnprocessable()
            ->assertJson([
                'status' => 422,
                'message' => 'Los datos proporcionados no son válidos',
                'data' => [
                    'errors' => [
                        'name' => ['The name field is required.'],
                    ],
                ],
            ])
            ->assertJsonStructure(['status', 'message', 'data' => ['errors' => ['name']]]);
    }

    public function test_unauthenticated_requests_use_the_standard_envelope(): void
    {
        Route::get('/api/_test/getProfile', fn (): array => ['id' => 1])->middleware('auth:sanctum');

        $response = $this->getJson('/api/_test/getProfile');

        $response->assertUnauthorized()->assertExactJson([
            'status' => 401,
            'message' => 'No autenticado',
            'data' => null,
        ]);
    }

    public function test_unknown_routes_use_the_standard_envelope(): void
    {
        $response = $this->getJson('/api/inexistente/getInexistente');

        $response->assertNotFound()->assertExactJson([
            'status' => 404,
            'message' => 'Página no encontrada',
            'data' => null,
        ]);
    }

    public function test_unhandled_exceptions_use_the_standard_envelope_without_leaking_details(): void
    {
        Route::get('/api/_test/getFailure', function (): never {
            throw new RuntimeException('Detalle interno secreto');
        });

        $response = $this->getJson('/api/_test/getFailure');

        $response->assertInternalServerError()->assertExactJson([
            'status' => 500,
            'message' => 'Error interno del servidor',
            'data' => null,
        ]);
    }
}
