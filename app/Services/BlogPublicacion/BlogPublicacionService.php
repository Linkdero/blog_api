<?php

namespace App\Services\BlogPublicacion;

use App\Models\BlogCategoria\BlogCategoria;
use App\Models\BlogPost\BlogPost;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class BlogPublicacionService
{
    private const RELACIONES_DETALLE = ['categoria', 'autor', 'usuario', 'serie', 'media', 'etiquetas', 'obras', 'review', 'topItems'];

    /**
     * @param  array<string, mixed>  $filtros
     */
    public function getPublicaciones(array $filtros = []): LengthAwarePaginator
    {
        $porPagina = max(1, min(100, (int) ($filtros['per_page'] ?? 15)));
        $buscar = $filtros['buscar'] ?? null;

        return BlogPost::query()
            ->with(['categoria', 'autor', 'usuario'])
            ->when(! empty($filtros['post_estado']), fn ($query) => $query->where('post_estado', $filtros['post_estado']))
            ->when(! empty($filtros['categoria_id']), fn ($query) => $query->where('categoria_id', $filtros['categoria_id']))
            ->when(! empty($filtros['autor_id']), fn ($query) => $query->where('autor_id', $filtros['autor_id']))
            ->when(! empty($filtros['post_tipo']), fn ($query) => $query->where('post_tipo', $filtros['post_tipo']))
            ->when($buscar, fn ($query) => $query->where(function ($subquery) use ($buscar): void {
                $subquery->where('post_titulo', 'like', '%'.$buscar.'%')
                    ->orWhere('post_extracto', 'like', '%'.$buscar.'%');
            }))
            ->orderByDesc('post_id')
            ->paginate($porPagina)
            ->withQueryString();
    }

    public function getPublicacion(int $postId): BlogPost
    {
        return BlogPost::query()->with(self::RELACIONES_DETALLE)->findOrFail($postId);
    }

    /**
     * @param  array<string, mixed>  $datos
     */
    public function setPublicacion(array $datos, int $usuarioId): BlogPost
    {
        return DB::transaction(function () use ($datos, $usuarioId): BlogPost {
            $etiquetas = $datos['etiqueta_ids'] ?? null;
            $obras = $datos['obra_ids'] ?? null;

            $atributos = Arr::only($datos, [
                'autor_id', 'categoria_id', 'serie_id', 'post_serie_orden', 'media_id',
                'post_tipo', 'post_titulo', 'post_extracto', 'post_contenido', 'post_estado',
                'post_publicado_at', 'post_destacado', 'post_tiene_spoilers', 'post_permite_comentarios',
                'post_minutos_lectura', 'post_seo_titulo', 'post_seo_descripcion', 'post_canonical_url', 'post_noindex',
            ]);

            if (! empty($datos['post_id'])) {
                $post = BlogPost::query()->findOrFail($datos['post_id']);
                $post->update($atributos);
            } else {
                $atributos['usuario_id'] = $usuarioId;
                $post = BlogPost::query()->create($atributos);
            }

            if (($atributos['post_estado'] ?? $post->post_estado) === 'publicado' && ! $post->post_publicado_at) {
                $post->update(['post_publicado_at' => now()]);
            }

            if ($etiquetas !== null) {
                $post->etiquetas()->sync($etiquetas);
            }

            if ($obras !== null) {
                $post->obras()->sync($obras);
            }

            return $post->load(self::RELACIONES_DETALLE);
        });
    }

    public function setEliminarPublicacion(int $postId): void
    {
        DB::transaction(function () use ($postId): void {
            BlogPost::query()->findOrFail($postId)->delete();
        });
    }

    /**
     * @return Collection<int, BlogCategoria>
     */
    public function getCategorias(): Collection
    {
        return BlogCategoria::query()
            ->orderBy('categoria_orden')
            ->orderBy('categoria_nombre')
            ->get();
    }
}
