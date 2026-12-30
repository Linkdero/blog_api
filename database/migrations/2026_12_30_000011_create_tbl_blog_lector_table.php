<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_lector', function (Blueprint $table): void {
            $table->id('lector_id');
            $table->unsignedBigInteger('media_id')->nullable();
            $table->string('lector_nombre', 191);
            $table->string('lector_slug', 191);
            $table->string('lector_email', 191);
            $table->string('lector_password');
            $table->text('lector_biografia')->nullable();
            $table->boolean('lector_activo')->default(true);
            $table->timestamp('lector_email_verificado_en')->nullable();
            $table->timestamp('lector_created_at')->nullable();
            $table->timestamp('lector_updated_at')->nullable();

            $table->unique('lector_slug', 'lector_slug_unique');
            $table->unique('lector_email', 'lector_email_unique');
            $table->foreign('media_id', 'fk_blog_lector_media')
                ->references('media_id')
                ->on('tbl_blog_media')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_lector');
    }
};
