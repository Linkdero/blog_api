<?php

namespace App\Http\Controllers\Api\BlogAutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogAutor\GetAutoresRequest;
use App\Http\Requests\BlogAutor\GetAutorRequest;
use App\Http\Requests\BlogAutor\SetAutorRequest;
use App\Services\BlogAutor\BlogAutorService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class BlogAutorController extends Controller
{
    public function __construct(private readonly BlogAutorService $blogAutorService) {}

    public function getAutores(GetAutoresRequest $request): JsonResponse
    {
        return response()->json($this->blogAutorService->getAutores($request->validated()));
    }

    public function getAutor(GetAutorRequest $request): JsonResponse
    {
        return response()->json($this->blogAutorService->getAutor($request->integer('autor_id')));
    }

    public function setAutor(SetAutorRequest $request): JsonResponse
    {
        $autor = $this->blogAutorService->setAutor($request->validated());

        return response()->json(
            $autor,
            $request->isMethod('put') ? Response::HTTP_OK : Response::HTTP_CREATED,
        );
    }

    public function setEliminarAutor(SetAutorRequest $request): JsonResponse
    {
        $autorId = $request->integer('autor_id');
        $this->blogAutorService->setEliminarAutor($autorId);

        return response()->json(['autor_id' => $autorId]);
    }
}
