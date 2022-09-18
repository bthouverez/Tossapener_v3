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
        Schema::create('members', function (Blueprint $table) {
            $table->increments('id');
            $table->boolean('sex');
            $table->string('lastname');
            $table->string('maiden_name')->nullable();
            $table->string('firstname');
            $table->date('birth_date')->nullable();
            $table->boolean('deceased')->nullable();
            $table->date('death_date')->nullable();
            $table->string('picture')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('work')->nullable();
            $table->string('address')->nullable();
            $table->unsignedInteger('branch_id');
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
        Schema::dropIfExists('members');
    }
};
