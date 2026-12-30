<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_categoria', function (Blueprint $table): void {
            $table->id('categoria_id');
            $table->unsignedBigInteger('categoria_padre_id')->nullable();
            $table->string('categoria_nombre', 100);
            $table->string('categoria_slug', 120);
            $table->text('categoria_descripcion')->nullable();
            $table->char('categoria_color', 7)->nullable();
            $table->string('categoria_icon')->nullable();
            $table->unsignedSmallInteger('categoria_orden')->default(0);
            $table->boolean('categoria_activo')->default(true);
            $table->timestamp('categoria_created_at')->nullable();
            $table->timestamp('categoria_updated_at')->nullable();

            $table->unique('categoria_slug', 'categoria_slug_unique');
            $table->foreign('categoria_padre_id', 'fk_categoria_padre')
                ->references('categoria_id')
                ->on('tbl_blog_categoria')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_categoria');
    }
};
