<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('hd4px_payments', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('order_id');
            $t->unsignedBigInteger('user_id');
            $t->string('gateway')->default('razorpay');
            $t->string('currency', 10)->default('INR');
            $t->decimal('amount', 12, 2);
            $t->string('gateway_order_id')->nullable();
            $t->string('gateway_payment_id')->nullable();
            $t->string('gateway_signature')->nullable();
            $t->enum('status', ['pending','success','failed','refunded'])->default('pending');
            $t->json('meta')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('hd4px_payments');
    }
};
