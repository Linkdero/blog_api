<?php

namespace Database\Seeders;

use App\Models\BlogAutor\BlogAutor;
use App\Models\BlogCategoria\BlogCategoria;
use App\Models\BlogEtiqueta\BlogEtiqueta;
use App\Models\BlogLector\BlogLector;
use App\Models\BlogObra\BlogObra;
use App\Models\BlogPost\BlogPost;
use App\Models\BlogSerie\BlogSerie;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $usuario = User::query()->where('usuario_email', 'test@example.com')->firstOrFail();

            $autor = BlogAutor::query()->firstOrCreate(
                ['usuario_id' => $usuario->usuario_id],
                [
                    'autor_nombre' => 'Linkdero',
                    'autor_biografia' => 'Autor principal del blog.',
                    'autor_redes' => [],
                    'autor_activo' => true,
                ],
            );

            $categoria = BlogCategoria::query()->firstOrCreate(
                ['categoria_nombre' => 'Videojuegos'],
                [
                    'categoria_descripcion' => 'Reseñas, tops y noticias de videojuegos.',
                    'categoria_color' => '#7C3AED',
                    'categoria_icon' => 'ki-filled ki-abstract-26',
                    'categoria_orden' => 1,
                    'categoria_activo' => true,
                ],
            );

            $serie = BlogSerie::query()->firstOrCreate(
                ['serie_nombre' => 'Especial Zelda'],
                ['serie_descripcion' => 'Artículos dedicados a la saga Zelda.'],
            );

            $etiqueta = BlogEtiqueta::query()->firstOrCreate(['etiqueta_nombre' => 'Nintendo']);

            $obra = BlogObra::query()->firstOrCreate(
                ['obra_titulo' => 'The Legend of Zelda: Tears of the Kingdom'],
                [
                    'obra_tipo' => 'videojuego',
                    'obra_sinopsis' => 'Aventura de mundo abierto de la saga Zelda.',
                    'obra_creador' => 'Nintendo',
                    'obra_datos_extra' => ['plataforma' => 'Nintendo Switch'],
                ],
            );

            $post = BlogPost::query()->firstOrCreate(
                ['post_titulo' => 'Top 10 mejores waifus de Zelda'],
                [
                    'usuario_id' => $usuario->usuario_id,
                    'autor_id' => $autor->autor_id,
                    'categoria_id' => $categoria->categoria_id,
                    'serie_id' => $serie->serie_id,
                    'post_serie_orden' => 1,
                    'post_tipo' => 'top',
                    'post_extracto' => 'Un recorrido por los personajes más queridos de la saga.',
                    'post_contenido' => '<p>Contenido de ejemplo del top de Zelda.</p>',
                    'post_estado' => 'publicado',
                    'post_publicado_at' => now(),
                    'post_destacado' => true,
                    'post_minutos_lectura' => 5,
                    'post_permite_comentarios' => true,
                ],
            );

            $post->etiquetas()->syncWithoutDetaching([$etiqueta->etiqueta_id]);
            $post->obras()->syncWithoutDetaching([$obra->obra_id]);

            BlogLector::query()->firstOrCreate(
                ['lector_email' => 'lector@example.com'],
                [
                    'lector_nombre' => 'Linkdero Lector',
                    'lector_password' => 'password',
                    'lector_activo' => true,
                ],
            );
        });
    }
}
