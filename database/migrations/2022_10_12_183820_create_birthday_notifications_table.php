<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('birthday_notifications', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->boolean('email')->nullable();
            $table->boolean('sms')->nullable();
            $table->boolean('atuyer')->nullable();
            $table->boolean('dhers')->nullable();
            $table->boolean('guigard')->nullable();
            $table->boolean('paulandre')->nullable();
            $table->boolean('henri')->nullable();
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
        Schema::dropIfExists('birthday_notifications');
    }
};
