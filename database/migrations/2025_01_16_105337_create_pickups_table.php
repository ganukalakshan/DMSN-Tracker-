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
        Schema::create('pickups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('number');
            $table->string('email');
            $table->string('address');
            $table->string('recName');
            $table->string('recNumber');
            $table->string('recEmail');
            $table->string('recAddress');
            $table->date('pDate');
            $table->string('payment');
            $table->string('vehicle');
            $table->text('pDescription');
            $table->string('pAddress');
            $table->text('pSpectial')->nullable();
            $table->timestamps();
            $table->text('note')->nullable();


            $table->enum('status', ['pending', 'approved'])->default('pending');
            $table->text('reason')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pickups');
    }
};