<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_comentario', function (Blueprint $table): void {
            $table->id('comentario_id');
            $table->unsignedBigInteger('post_id');
            $table->unsignedBigInteger('comentario_padre_id')->nullable();
            $table->unsignedBigInteger('lector_id');
            $table->text('comentario_contenido');
            $table->string('comentario_estado', 20)->default('pendiente');
            $table->char('comentario_ip_hash', 64)->nullable();
            $table->timestamp('comentario_created_at')->nullable();
            $table->timestamp('comentario_updated_at')->nullable();

            $table->index(['post_id', 'comentario_estado', 'comentario_created_at'], 'comentario_post_estado_created_index');
            $table->foreign('post_id', 'fk_blog_comentario_post')
                ->references('post_id')
                ->on('tbl_blog_post')
                ->cascadeOnDelete();
            $table->foreign('comentario_padre_id', 'fk_blog_comentario_padre')
                ->references('comentario_id')
                ->on('tbl_blog_comentario')
                ->cascadeOnDelete();
            $table->foreign('lector_id', 'fk_blog_comentario_lector')
                ->references('lector_id')
                ->on('tbl_blog_lector')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_comentario');
    }
};
