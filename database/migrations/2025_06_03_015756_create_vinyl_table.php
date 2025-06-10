<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVinylTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vinyl', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title')->nullable();
            $table->string('artist')->nullable();
            $table->string('genre')->nullable();
            $table->longText('description')->nullable();
            $table->integer('releaseYear')->nullable();
            $table->decimal('price')->nullable();
            $table->integer('stockQuantity')->nullable();
            $table->string('coverImage')->nullable();
            $table->text('trackList')->nullable();
            $table->string('label')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vinyl');
    }
}
