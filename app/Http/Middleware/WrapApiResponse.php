<?php

namespace App\Http\Middleware;

use App\Http\Responses\ApiResponse;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WrapApiResponse
{
    /**
     * Wrap every JSON response that is not already enveloped.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldWrap($response)) {
            return $response;
        }

        $payload = ApiResponse::getPayload(
            $this->getDecodedContent($response),
            $response->getStatusCode(),
        );

        $response->setContent(json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE,
        ));

        $response->headers->set('Content-Type', 'application/json');
        $response->headers->set(ApiResponse::HEADER, '1');

        return $response;
    }

    private function shouldWrap(Response $response): bool
    {
        if ($response->headers->has(ApiResponse::HEADER)) {
            return false;
        }

        if (in_array($response->getStatusCode(), [204, 304], true)) {
            return false;
        }

        $isJson = $response instanceof JsonResponse
            || str_contains((string) $response->headers->get('Content-Type'), 'json');

        return $isJson;
    }

    private function getDecodedContent(Response $response): mixed
    {
        $content = $response->getContent();

        if ($content === false || $content === '') {
            return null;
        }

        $decoded = json_decode($content, true);

        return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
    }
}
