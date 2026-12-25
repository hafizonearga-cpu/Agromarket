<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pembayaran simulasi (transfer manual / COD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->enum('method', ['transfer', 'cod']);
            $table->enum('status', ['belum_dibayar', 'menunggu_verifikasi', 'lunas', 'dibatalkan'])->default('belum_dibayar');
            $table->decimal('amount', 14, 2);
            $table->string('proof')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
