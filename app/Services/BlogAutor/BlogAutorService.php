<?php

namespace App\Services\BlogAutor;

use App\Models\BlogAutor\BlogAutor;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BlogAutorService
{
    /**
     * @param  array<string, mixed>  $filtros
     */
    public function getAutores(array $filtros = []): LengthAwarePaginator
    {
        $porPagina = max(1, min(100, (int) ($filtros['per_page'] ?? 15)));
        $buscar = $filtros['buscar'] ?? null;

        return BlogAutor::query()
            ->with(['usuario', 'media'])
            ->when($buscar, fn ($query) => $query->where('autor_nombre', 'like', '%'.$buscar.'%'))
            ->when(isset($filtros['autor_activo']), fn ($query) => $query->where('autor_activo', (bool) $filtros['autor_activo']))
            ->orderBy('autor_nombre')
            ->paginate($porPagina)
            ->withQueryString();
    }

    public function getAutor(int $autorId): BlogAutor
    {
        return BlogAutor::query()->with(['usuario', 'media'])->findOrFail($autorId);
    }

    /**
     * @param  array<string, mixed>  $datos
     */
    public function setAutor(array $datos): BlogAutor
    {
        return DB::transaction(function () use ($datos): BlogAutor {
            $atributos = Arr::only($datos, [
                'usuario_id', 'media_id', 'autor_nombre', 'autor_biografia', 'autor_redes', 'autor_activo',
            ]);

            if (! empty($datos['autor_id'])) {
                $autor = BlogAutor::query()->findOrFail($datos['autor_id']);
                $autor->update($atributos);
            } else {
                $autor = BlogAutor::query()->create($atributos);
            }

            return $autor->load(['usuario', 'media']);
        });
    }

    public function setEliminarAutor(int $autorId): void
    {
        try {
            DB::transaction(function () use ($autorId): void {
                BlogAutor::query()->findOrFail($autorId)->delete();
            });
        } catch (QueryException) {
            throw ValidationException::withMessages([
                'autor_id' => ['No se puede eliminar el autor porque tiene publicaciones asociadas.'],
            ]);
        }
    }
}
