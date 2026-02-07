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
        Schema::table('transaksis', function (Blueprint $table) {
            $table->integer('uang_dibayar')->nullable();
            $table->integer('kembalian')->nullable();
            $table->string('status_qris')->nullable();
            $table->string('status_transaksi')->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn(['uang_dibayar', 'kembalian', 'status_qris', 'status_transaksi']);
        });
    }
};
