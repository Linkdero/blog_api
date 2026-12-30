<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_post_etiqueta', function (Blueprint $table): void {
            $table->unsignedBigInteger('post_id');
            $table->unsignedBigInteger('etiqueta_id');

            $table->primary(['post_id', 'etiqueta_id']);
            $table->foreign('post_id', 'fk_blog_post_etiqueta_post')
                ->references('post_id')
                ->on('tbl_blog_post')
                ->cascadeOnDelete();
            $table->foreign('etiqueta_id', 'fk_blog_post_etiqueta_etiqueta')
                ->references('etiqueta_id')
                ->on('tbl_blog_etiqueta')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_post_etiqueta');
    }
};
