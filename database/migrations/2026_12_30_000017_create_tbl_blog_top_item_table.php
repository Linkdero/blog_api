<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_top_item', function (Blueprint $table): void {
            $table->id('top_item_id');
            $table->unsignedBigInteger('post_id');
            $table->unsignedBigInteger('obra_id')->nullable();
            $table->unsignedBigInteger('media_id')->nullable();
            $table->unsignedSmallInteger('top_item_posicion');
            $table->string('top_item_titulo', 255);
            $table->text('top_item_descripcion')->nullable();
            $table->string('top_item_video_url', 500)->nullable();

            $table->unique(['post_id', 'top_item_posicion'], 'top_item_posicion_unique');
            $table->foreign('post_id', 'fk_blog_top_item_post')
                ->references('post_id')
                ->on('tbl_blog_post')
                ->cascadeOnDelete();
            $table->foreign('obra_id', 'fk_blog_top_item_obra')
                ->references('obra_id')
                ->on('tbl_blog_obra')
                ->nullOnDelete();
            $table->foreign('media_id', 'fk_blog_top_item_media')
                ->references('media_id')
                ->on('tbl_blog_media')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_top_item');
    }
};
