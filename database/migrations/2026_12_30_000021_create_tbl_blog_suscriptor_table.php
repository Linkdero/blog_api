<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_blog_suscriptor', function (Blueprint $table): void {
            $table->id('suscriptor_id');
            $table->string('suscriptor_email', 191);
            $table->string('suscriptor_nombre', 100)->nullable();
            $table->char('suscriptor_token', 64);
            $table->dateTime('suscriptor_confirmado_at')->nullable();
            $table->dateTime('suscriptor_baja_at')->nullable();
            $table->timestamp('suscriptor_created_at')->nullable();
            $table->timestamp('suscriptor_updated_at')->nullable();

            $table->unique('suscriptor_email', 'suscriptor_email_unique');
            $table->unique('suscriptor_token', 'suscriptor_token_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_blog_suscriptor');
    }
};
