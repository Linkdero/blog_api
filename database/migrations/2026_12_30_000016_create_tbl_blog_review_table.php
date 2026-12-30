<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_review', function (Blueprint $table): void {
            $table->unsignedBigInteger('post_id')->primary();
            $table->unsignedBigInteger('obra_id');
            $table->decimal('review_puntuacion', 3, 1)->nullable();
            $table->json('review_pros')->nullable();
            $table->json('review_contras')->nullable();
            $table->text('review_veredicto')->nullable();
            $table->string('review_plataforma', 100)->nullable();

            $table->foreign('post_id', 'fk_blog_review_post')
                ->references('post_id')
                ->on('tbl_blog_post')
                ->cascadeOnDelete();
            $table->foreign('obra_id', 'fk_blog_review_obra')
                ->references('obra_id')
                ->on('tbl_blog_obra')
                ->restrictOnDelete();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE tbl_blog_review ADD CONSTRAINT chk_blog_review_puntuacion CHECK (review_puntuacion BETWEEN 0 AND 10)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_review');
    }
};
