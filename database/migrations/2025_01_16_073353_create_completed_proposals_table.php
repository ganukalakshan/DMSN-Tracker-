<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompletedProposalsTable extends Migration
{
    public function up()
    {
        Schema::create('completed_proposals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('number');
            $table->string('email');
            $table->string('district');
            $table->string('address');
            $table->text('reason')->nullable(); // For completed reason
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('completed_proposals');
    }
}