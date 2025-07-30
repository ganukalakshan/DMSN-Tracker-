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
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('number');
            $table->string('email');
            $table->string('district');
            $table->text('address');
            $table->timestamps();
            $table->text('note')->nullable();
            $table->text('reason')->nullable();


            $table->enum('status', ['pending', 'approved'])->default('pending');

        });
    }

    public function down()
    {
        Schema::dropIfExists('proposals');
    }
};