<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public const HEADER = 'X-Api-Envelope';

    /**
     * Build the standard {status, message, data} envelope.
     */
    public static function make(mixed $data = null, int $status = 200, ?string $message = null): JsonResponse
    {
        return new JsonResponse(
            self::getPayload($data, $status, $message),
            $status,
            [self::HEADER => '1'],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
        );
    }

    /**
     * @return array{status: int, message: string, data: mixed}
     */
    public static function getPayload(mixed $data = null, int $status = 200, ?string $message = null): array
    {
        return [
            'status' => $status,
            'message' => $message ?? self::getMessage($status),
            'data' => $data,
        ];
    }

    public static function getMessage(int $status): string
    {
        return match ($status) {
            200 => 'Respuesta exitosa',
            201 => 'Recurso creado',
            202 => 'Solicitud aceptada',
            204 => 'Sin contenido',
            301 => 'Movido permanentemente',
            302 => 'Encontrado',
            400 => 'Solicitud incorrecta',
            401 => 'No autenticado',
            403 => 'Acceso denegado',
            404 => 'Página no encontrada',
            405 => 'Método no permitido',
            409 => 'Conflicto',
            419 => 'Sesión expirada',
            422 => 'Los datos proporcionados no son válidos',
            429 => 'Demasiadas solicitudes',
            500 => 'Error interno del servidor',
            502 => 'Respuesta inválida del servidor',
            503 => 'Servicio no disponible',
            default => $status >= 500
                ? 'Error interno del servidor'
                : ($status >= 400 ? 'Error en la solicitud' : 'Respuesta exitosa'),
        };
    }
}
