<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pastikan tidak bikin ulang kalau sudah ada
        if (!Schema::hasTable('kasirs')) {
            Schema::create('kasirs', function (Blueprint $table) {
                $table->bigIncrements('id_kasir');
                $table->string('nama');
                $table->string('password');
                $table->timestamps(); // created_at & updated_at
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kasirs');
    }
};
