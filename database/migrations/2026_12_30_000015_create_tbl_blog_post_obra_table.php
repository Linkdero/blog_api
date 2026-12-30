<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_post_obra', function (Blueprint $table): void {
            $table->unsignedBigInteger('post_id');
            $table->unsignedBigInteger('obra_id');

            $table->primary(['post_id', 'obra_id']);
            $table->foreign('post_id', 'fk_blog_post_obra_post')
                ->references('post_id')
                ->on('tbl_blog_post')
                ->cascadeOnDelete();
            $table->foreign('obra_id', 'fk_blog_post_obra_obra')
                ->references('obra_id')
                ->on('tbl_blog_obra')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_post_obra');
    }
};
