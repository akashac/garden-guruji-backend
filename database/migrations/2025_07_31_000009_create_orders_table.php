<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hd4px_orders', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('order_number')->unique();
            $table->enum('status', ['pending', 'paid', 'shipped', 'delivered', 'cancelled'])->default('pending');
            $table->enum('payment_method', ['cod', 'online']);
            $table->decimal('total_amount', 10, 2);
            $table->unsignedBigInteger('shipping_address');
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hd4px_orders');
    }
};
