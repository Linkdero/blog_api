<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_serie', function (Blueprint $table): void {
            $table->id('serie_id');
            $table->string('serie_nombre', 191);
            $table->string('serie_slug', 191);
            $table->text('serie_descripcion')->nullable();
            $table->timestamp('serie_created_at')->nullable();
            $table->timestamp('serie_updated_at')->nullable();

            $table->unique('serie_slug', 'serie_slug_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_serie');
    }
};
