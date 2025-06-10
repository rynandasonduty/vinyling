<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vinyls', function (Blueprint $table) {
            $table->uuid('vinylID')->primary();
            $table->string('title');
            $table->string('artist');
            $table->string('genre');
            $table->text('description');
            $table->integer('releaseYear');
            $table->decimal('price', 10, 2);
            $table->integer('stockQuantity');
            $table->string('coverImage');
            $table->text('trackList');
            $table->string('label');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vinyls');
    }
};