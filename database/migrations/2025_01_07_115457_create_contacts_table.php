<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('number');
            $table->string('city')->nullable();
            $table->text('message');
            $table->timestamps();
            $table->text('note')->nullable();
            $table->enum('status', ['pending', 'approved'])->default('pending');
        });
    }

    public function down()
    {
        Schema::dropIfExists('contacts');
    }
};