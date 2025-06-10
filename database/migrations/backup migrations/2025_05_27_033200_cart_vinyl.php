<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_vinyl', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->onDelete('cascade');
            $table->uuid('vinylID');
            $table->integer('quantity')->default(1);
            $table->timestamps();

            $table->foreign('vinylID')->references('vinylID')->on('vinyls')->onDelete('cascade');
            $table->unique(['cart_id', 'vinylID']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_vinyl');
    }
};