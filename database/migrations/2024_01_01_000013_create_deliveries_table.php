<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('status', [
                'available',   // menunggu diambil driver
                'taken',       // sudah diambil driver, belum jalan
                'on_delivery', // sedang diantar
                'completed',
                'overdue',     // terlambat, ditangani admin
            ])->default('available');

            $table->unsignedBigInteger('fee')->default(0); // pendapatan driver
            $table->timestamp('taken_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('estimated_at')->nullable(); // buat cek overdue
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
