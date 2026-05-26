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
        Schema::create('contact_us', function (Blueprint $table) {
            $table->id();

            $table->string('address');
            $table->string('phone');

            $table->string('opening_hour')->nullable();
            $table->string('booking')->nullable();

            $table->string('tiktok_link')->nullable();
            $table->string('facebook_link')->nullable();
            $table->string('instagram_link')->nullable();

            $table->text('map_link')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('contact_us');
    }
};