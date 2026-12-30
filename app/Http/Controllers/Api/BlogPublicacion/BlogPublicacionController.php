<?php

namespace App\Http\Controllers\Api\BlogPublicacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogPublicacion\GetPublicacionesRequest;
use App\Http\Requests\BlogPublicacion\GetPublicacionRequest;
use App\Http\Requests\BlogPublicacion\SetPublicacionRequest;
use App\Services\BlogPublicacion\BlogPublicacionService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class BlogPublicacionController extends Controller
{
    public function __construct(private readonly BlogPublicacionService $blogPublicacionService) {}

    public function getPublicaciones(GetPublicacionesRequest $request): JsonResponse
    {
        return response()->json($this->blogPublicacionService->getPublicaciones($request->validated()));
    }

    public function getPublicacion(GetPublicacionRequest $request): JsonResponse
    {
        return response()->json($this->blogPublicacionService->getPublicacion($request->integer('post_id')));
    }

    public function setPublicacion(SetPublicacionRequest $request): JsonResponse
    {
        $publicacion = $this->blogPublicacionService->setPublicacion(
            $request->validated(),
            $request->user()->usuario_id,
        );

        return response()->json(
            $publicacion,
            $request->isMethod('put') ? Response::HTTP_OK : Response::HTTP_CREATED,
        );
    }

    public function setEliminarPublicacion(SetPublicacionRequest $request): JsonResponse
    {
        $postId = $request->integer('post_id');
        $this->blogPublicacionService->setEliminarPublicacion($postId);

        return response()->json(['post_id' => $postId]);
    }

    public function getCategorias(): JsonResponse
    {
        return response()->json($this->blogPublicacionService->getCategorias());
    }
}
