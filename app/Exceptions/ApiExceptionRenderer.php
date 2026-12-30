<?php

namespace App\Exceptions;

use App\Http\Responses\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class ApiExceptionRenderer
{
    /**
     * Render any exception using the standard {status, message, data} envelope.
     */
    public function getResponse(Throwable $exception): JsonResponse
    {
        [$status, $data] = match (true) {
            $exception instanceof ValidationException => [
                422,
                ['errors' => $exception->errors()],
            ],
            $exception instanceof AuthenticationException => [401, null],
            $exception instanceof AuthorizationException => [403, null],
            $exception instanceof ModelNotFoundException => [404, null],
            $exception instanceof HttpResponseException => [
                $exception->getResponse()->getStatusCode(),
                null,
            ],
            $exception instanceof HttpExceptionInterface => [
                $exception->getStatusCode(),
                null,
            ],
            default => [500, null],
        };

        return ApiResponse::make($data, $status);
    }
}
