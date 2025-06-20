<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUserManagementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('UserManagement', function (Blueprint $table) {
            $table->increments('id');
            $table->string('Username')->nullable();
            $table->string('Email')->nullable();
            $table->string('Roles')->nullable();
            $table->string('Permission')->nullable();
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
        Schema::dropIfExists('UserManagement');
    }
}
