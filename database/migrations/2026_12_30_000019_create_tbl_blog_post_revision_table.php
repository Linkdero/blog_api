<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_post_revision', function (Blueprint $table): void {
            $table->id('revision_id');
            $table->unsignedBigInteger('post_id');
            $table->unsignedBigInteger('usuario_id');
            $table->string('revision_titulo', 255);
            $table->longText('revision_contenido')->nullable();
            $table->timestamp('revision_created_at')->nullable();

            $table->index(['post_id', 'revision_created_at'], 'revision_post_created_index');
            $table->foreign('post_id', 'fk_blog_revision_post')
                ->references('post_id')
                ->on('tbl_blog_post')
                ->cascadeOnDelete();
            $table->foreign('usuario_id', 'fk_blog_revision_usuario')
                ->references('usuario_id')
                ->on('tbl_usuario')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_post_revision');
    }
};
