<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_post_vista', function (Blueprint $table): void {
            $table->unsignedBigInteger('post_id');
            $table->date('vista_fecha');
            $table->unsignedInteger('vista_total')->default(0);

            $table->primary(['post_id', 'vista_fecha']);
            $table->index('vista_fecha', 'vista_fecha_index');
            $table->foreign('post_id', 'fk_blog_post_vista_post')
                ->references('post_id')
                ->on('tbl_blog_post')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_post_vista');
    }
};
