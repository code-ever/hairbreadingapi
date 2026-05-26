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
        Schema::create('heroes', function (Blueprint $table) {
            $table->id();

            // Multiple slider images
            $table->json('images')->nullable();

            // Captions
            $table->string('caption1')->nullable();
            $table->string('caption2')->nullable();

            // Image titles
            $table->string('imagetitle1')->nullable();
            $table->string('imagetitle2')->nullable();

            // Discount
            $table->string('discount')->nullable();
            $table->string('discounttitle')->nullable();

            // Reviews
            $table->string('review')->nullable(); // e.g 4 Years+

            // Opening time
            $table->string('openingtime')->nullable();

            // Years
            $table->string('years')->nullable();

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
        Schema::dropIfExists('heroes');
    }
};