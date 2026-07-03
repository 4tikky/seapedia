<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // buyer
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('address_id')->constrained();
            $table->foreignId('voucher_id')->nullable()->constrained()->nullOnDelete();

            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('tax'); // PPN 12%
            $table->unsignedBigInteger('discount')->default(0);
            $table->unsignedBigInteger('shipping_fee')->default(0);
            $table->unsignedBigInteger('total');

            $table->enum('status', [
                'pending',    // baru dibuat, belum dibayar
                'paid',       // sudah dibayar, menunggu diambil driver
                'processing', // seller sedang siapkan
                'shipped',    // driver sedang mengantar
                'delivered',  // selesai
                'cancelled',
            ])->default('pending');

            $table->string('payment_method')->default('wallet');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
