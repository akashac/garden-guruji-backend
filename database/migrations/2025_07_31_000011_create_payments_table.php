<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hd4px_payments', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->string('payment_id');
            $table->decimal('amount', 10, 2);
            $table->string('status');
            $table->string('method');
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hd4px_payments');
    }
};
