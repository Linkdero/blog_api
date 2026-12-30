<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_autor', function (Blueprint $table): void {
            $table->id('autor_id');
            $table->unsignedBigInteger('usuario_id');
            $table->unsignedBigInteger('media_id')->nullable();
            $table->string('autor_nombre', 191);
            $table->string('autor_slug', 191);
            $table->text('autor_biografia')->nullable();
            $table->json('autor_redes')->nullable();
            $table->boolean('autor_activo')->default(true);
            $table->timestamp('autor_created_at')->nullable();
            $table->timestamp('autor_updated_at')->nullable();

            $table->unique('usuario_id', 'autor_usuario_unique');
            $table->unique('autor_slug', 'autor_slug_unique');
            $table->foreign('usuario_id', 'fk_blog_autor_usuario')
                ->references('usuario_id')
                ->on('tbl_usuario')
                ->restrictOnDelete();
            $table->foreign('media_id', 'fk_blog_autor_media')
                ->references('media_id')
                ->on('tbl_blog_media')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_autor');
    }
};
