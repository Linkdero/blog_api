<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_obra', function (Blueprint $table): void {
            $table->id('obra_id');
            $table->string('obra_tipo', 30);
            $table->string('obra_titulo', 255);
            $table->string('obra_slug', 191);
            $table->text('obra_sinopsis')->nullable();
            $table->date('obra_fecha_lanzamiento')->nullable();
            $table->string('obra_creador', 255)->nullable();
            $table->unsignedBigInteger('media_id')->nullable();
            $table->json('obra_datos_extra')->nullable();
            $table->timestamp('obra_created_at')->nullable();
            $table->timestamp('obra_updated_at')->nullable();

            $table->unique('obra_slug', 'obra_slug_unique');
            $table->index('obra_tipo', 'obra_tipo_index');
            $table->foreign('media_id', 'fk_blog_obra_media')
                ->references('media_id')
                ->on('tbl_blog_media')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_obra');
    }
};
