<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hd4px_wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('hd4px_users')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('hd4px_products')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hd4px_wishlists');
    }
};
