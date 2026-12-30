<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_redireccion', function (Blueprint $table): void {
            $table->id('redireccion_id');
            $table->string('redireccion_origen', 500);
            $table->string('redireccion_destino', 500);
            $table->unsignedSmallInteger('redireccion_codigo')->default(301);
            $table->timestamp('redireccion_created_at')->nullable();
            $table->timestamp('redireccion_updated_at')->nullable();

            $table->unique('redireccion_origen', 'redireccion_origen_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_redireccion');
    }
};
