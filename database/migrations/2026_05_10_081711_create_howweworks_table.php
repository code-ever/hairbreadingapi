<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('howweworks', function (Blueprint $table) {
            $table->id();

            // step number (e.g 1, 2, 3)
            $table->integer('number')->nullable();

            // title of the step
            $table->string('title')->nullable();

            // description of the step
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('howweworks');
    }
};