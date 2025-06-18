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
    Schema::create('reviews', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->unsignedInteger('vinyl_id');
        $table->unsignedTinyInteger('rating'); // Rating dari 1 sampai 5
        $table->text('comment');
        $table->timestamps();

        $table->foreign('vinyl_id')->references('id')->on('vinyl')->onDelete('cascade');
        // Menjadikan setiap user hanya bisa mereview satu produk sekali
        $table->unique(['user_id', 'vinyl_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
