<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_etiqueta', function (Blueprint $table): void {
            $table->id('etiqueta_id');
            $table->string('etiqueta_nombre', 100);
            $table->string('etiqueta_slug', 120);
            $table->timestamp('etiqueta_created_at')->nullable();
            $table->timestamp('etiqueta_updated_at')->nullable();

            $table->unique('etiqueta_slug', 'etiqueta_slug_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_etiqueta');
    }
};
