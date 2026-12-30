<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_media', function (Blueprint $table): void {
            $table->id('media_id');
            $table->string('media_ruta', 500);
            $table->string('media_nombre');
            $table->string('media_mime', 100);
            $table->unsignedInteger('media_peso_bytes')->default(0);
            $table->unsignedSmallInteger('media_ancho')->nullable();
            $table->unsignedSmallInteger('media_alto')->nullable();
            $table->string('media_alt')->nullable();
            $table->string('media_creditos')->nullable();
            $table->timestamp('media_created_at')->nullable();
            $table->timestamp('media_updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_media');
    }
};
