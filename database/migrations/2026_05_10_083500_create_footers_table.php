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
        Schema::create('footers', function (Blueprint $table) {
            $table->id();

            // contact details
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('secondphone')->nullable();
            $table->string('email')->nullable();

            // opening time
            $table->string('openingtime')->nullable();

            // social links
            $table->text('tiktoklink')->nullable();
            $table->text('facebooklink')->nullable();
            $table->text('instagramlink')->nullable();
            $table->text('telegramlink')->nullable();

            // social names (handles)
            $table->string('tiktokname')->nullable();
            $table->string('instagramname')->nullable();
            $table->string('facebookname')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('footers');
    }
};