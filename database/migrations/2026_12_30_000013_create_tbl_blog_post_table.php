<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_post', function (Blueprint $table): void {
            $table->id('post_id');
            $table->unsignedBigInteger('usuario_id');
            $table->unsignedBigInteger('autor_id');
            $table->unsignedBigInteger('categoria_id');
            $table->unsignedBigInteger('serie_id')->nullable();
            $table->unsignedSmallInteger('post_serie_orden')->nullable();
            $table->unsignedBigInteger('media_id')->nullable();
            $table->string('post_tipo', 20)->default('articulo');
            $table->string('post_titulo', 255);
            $table->string('post_slug', 191);
            $table->string('post_extracto', 500)->nullable();
            $table->longText('post_contenido')->nullable();
            $table->string('post_estado', 20)->default('borrador');
            $table->dateTime('post_publicado_at')->nullable();
            $table->boolean('post_destacado')->default(false);
            $table->boolean('post_tiene_spoilers')->default(false);
            $table->boolean('post_permite_comentarios')->default(true);
            $table->unsignedSmallInteger('post_minutos_lectura')->nullable();
            $table->string('post_seo_titulo', 70)->nullable();
            $table->string('post_seo_descripcion', 160)->nullable();
            $table->string('post_canonical_url', 500)->nullable();
            $table->boolean('post_noindex')->default(false);
            $table->timestamp('post_created_at')->nullable();
            $table->timestamp('post_updated_at')->nullable();
            $table->timestamp('post_deleted_at')->nullable();

            $table->unique('post_slug', 'post_slug_unique');
            $table->index(['post_estado', 'post_publicado_at'], 'post_estado_publicado_index');
            $table->index(['categoria_id', 'post_estado', 'post_publicado_at'], 'post_categoria_estado_publicado_index');
            $table->index('autor_id', 'post_autor_index');
            $table->foreign('usuario_id', 'fk_blog_post_usuario')
                ->references('usuario_id')
                ->on('tbl_usuario')
                ->restrictOnDelete();
            $table->foreign('autor_id', 'fk_blog_post_autor')
                ->references('autor_id')
                ->on('tbl_blog_autor')
                ->restrictOnDelete();
            $table->foreign('categoria_id', 'fk_blog_post_categoria')
                ->references('categoria_id')
                ->on('tbl_blog_categoria')
                ->restrictOnDelete();
            $table->foreign('serie_id', 'fk_blog_post_serie')
                ->references('serie_id')
                ->on('tbl_blog_serie')
                ->nullOnDelete();
            $table->foreign('media_id', 'fk_blog_post_media')
                ->references('media_id')
                ->on('tbl_blog_media')
                ->nullOnDelete();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE tbl_blog_post ADD FULLTEXT post_busqueda_fulltext (post_titulo, post_extracto, post_contenido)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_post');
    }
};
