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
        Schema::create('visituses', function (Blueprint $table) {
            $table->id();

            // e.g Open 7 times in a week
            $table->string('open_days')->nullable();

            // address
            $table->text('address')->nullable();

            // phone number
            $table->string('number')->nullable();

            // working hours (e.g 7am - 7pm)
            $table->string('time')->nullable();

            // google maps link
            $table->text('maplink')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('visituses');
    }
};