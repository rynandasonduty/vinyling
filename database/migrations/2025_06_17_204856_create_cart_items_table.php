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
    Schema::create('cart_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cart_id')->constrained()->onDelete('cascade'); // Cocok dengan 'id' dari tabel carts (BIGINT)

        // PENTING: Menyesuaikan dengan tipe data 'id' dari tabel vinyl Anda
        $table->unsignedInteger('vinyl_id'); 
        $table->foreign('vinyl_id')->references('id')->on('vinyl')->onDelete('cascade');

        $table->unsignedInteger('quantity')->default(1);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
