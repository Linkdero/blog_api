<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class HealthControllerTest extends TestCase
{
    public function test_health_endpoint_reports_backend_status_inside_the_standard_envelope(): void
    {
        $response = $this->getJson('/api/health/getHealth');

        $response->assertOk()
            ->assertJson([
                'status' => 200,
                'message' => 'Respuesta exitosa',
                'data' => [
                    'status' => 'ok',
                    'service' => config('app.name'),
                    'database' => 'connected',
                ],
            ])
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'status',
                    'service',
                    'laravel_version',
                    'database',
                    'records_revision',
                    'server_time',
                ],
            ]);

        $this->assertNotEmpty($response->json('data.records_revision'));
    }
}
