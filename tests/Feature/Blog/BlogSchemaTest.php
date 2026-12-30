<?php

namespace Tests\Feature\Blog;

use App\Models\BlogAutor\BlogAutor;
use App\Models\BlogCategoria\BlogCategoria;
use App\Models\BlogComentario\BlogComentario;
use App\Models\BlogEtiqueta\BlogEtiqueta;
use App\Models\BlogLector\BlogLector;
use App\Models\BlogPost\BlogPost;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BlogSchemaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('tbl_usuario')) {
            Schema::create('tbl_usuario', function (Blueprint $table): void {
                $table->id('usuario_id');
                $table->string('usuario_nombre');
            });
        }

        DB::table('tbl_usuario')->insert([
            'usuario_id' => 1,
            'usuario_nombre' => 'Admin',
        ]);
    }

    public function test_it_generates_unique_automatic_slugs_for_posts_and_keeps_them_stable(): void
    {
        $autor = BlogAutor::query()->create([
            'usuario_id' => 1,
            'autor_nombre' => 'Linkdero',
            'autor_redes' => [],
            'autor_activo' => true,
        ]);
        $categoria = BlogCategoria::query()->create([
            'categoria_nombre' => 'Videojuegos',
            'categoria_activo' => true,
            'categoria_orden' => 1,
        ]);

        $primerPost = BlogPost::query()->create([
            'usuario_id' => 1,
            'autor_id' => $autor->autor_id,
            'categoria_id' => $categoria->categoria_id,
            'post_titulo' => 'Top 10 mejores waifus de Zelda',
        ]);

        $segundoPost = BlogPost::query()->create([
            'usuario_id' => 1,
            'autor_id' => $autor->autor_id,
            'categoria_id' => $categoria->categoria_id,
            'post_titulo' => 'Top 10 mejores waifus de Zelda',
        ]);

        $this->assertSame('linkdero', $autor->fresh()->autor_slug);
        $this->assertSame('videojuegos', $categoria->fresh()->categoria_slug);
        $this->assertSame('top_10_mejores_waifus_de_zelda', $primerPost->fresh()->post_slug);
        $this->assertSame('top_10_mejores_waifus_de_zelda_2', $segundoPost->fresh()->post_slug);

        $primerPost->update(['post_titulo' => 'Otro título distinto']);

        $this->assertSame('top_10_mejores_waifus_de_zelda', $primerPost->fresh()->post_slug);
    }

    public function test_reader_profiles_have_their_own_independent_profile_data(): void
    {
        $lector = BlogLector::query()->create([
            'lector_nombre' => 'Linkdero',
            'lector_email' => 'lector@example.com',
            'lector_password' => 'password',
        ]);

        $otroLector = BlogLector::query()->create([
            'lector_nombre' => 'Linkdero',
            'lector_email' => 'lector2@example.com',
            'lector_password' => 'password',
        ]);

        $this->assertSame('linkdero', $lector->fresh()->lector_slug);
        $this->assertSame('linkdero_2', $otroLector->fresh()->lector_slug);
        $this->assertNotSame('password', $lector->fresh()->getRawOriginal('lector_password'));
        $this->assertArrayNotHasKey('lector_password', $lector->fresh()->toArray());
        $this->assertArrayNotHasKey('usuario_id', $lector->fresh()->getAttributes());
    }

    public function test_posts_relation_to_creator_user_author_and_comments_to_readers(): void
    {
        $autor = BlogAutor::query()->create([
            'usuario_id' => 1,
            'autor_nombre' => 'Linkdero',
            'autor_redes' => [],
            'autor_activo' => true,
        ]);
        $categoria = BlogCategoria::query()->create(['categoria_nombre' => 'Anime', 'categoria_activo' => true]);
        $etiqueta = BlogEtiqueta::query()->create(['etiqueta_nombre' => 'Shonen']);
        $lector = BlogLector::query()->create([
            'lector_nombre' => 'Lector',
            'lector_email' => 'lector@example.com',
            'lector_password' => 'password',
        ]);

        $post = BlogPost::query()->create([
            'usuario_id' => 1,
            'autor_id' => $autor->autor_id,
            'categoria_id' => $categoria->categoria_id,
            'post_titulo' => 'Mi primera entrada',
        ]);
        $post->etiquetas()->attach($etiqueta->etiqueta_id);

        $comentario = BlogComentario::query()->create([
            'post_id' => $post->post_id,
            'lector_id' => $lector->lector_id,
            'comentario_contenido' => 'Buen artículo.',
        ]);

        $this->assertSame(1, $post->fresh()->usuario->usuario_id);
        $this->assertSame('Linkdero', $post->fresh()->autor->autor_nombre);
        $this->assertSame('Anime', $post->fresh()->categoria->categoria_nombre);
        $this->assertSame('Shonen', $post->fresh()->etiquetas->first()->etiqueta_nombre);
        $this->assertSame('Lector', $comentario->fresh()->lector->lector_nombre);
        $this->assertDatabaseHas('tbl_blog_post', ['post_slug' => 'mi_primera_entrada']);
    }
}
