<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // dalam file ...drop_user_managements_table.php
public function up()
{
    Schema::dropIfExists('user_managements');
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
