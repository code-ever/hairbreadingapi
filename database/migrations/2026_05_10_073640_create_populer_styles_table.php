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
        Schema::create('populer_styles', function (Blueprint $table) {
            $table->id();

            $table->string('image')->nullable();

            $table->integer('like')->default(0);

            $table->string('title')->nullable();

            $table->text('description')->nullable();

            // nullable discount
            $table->string('discount')->nullable();

            // price/amount
            $table->string('amount')->nullable();

            // e.g 4-5 Hours
            $table->string('hourstofinish')->nullable();

            // e.g Best for: Brides, special occasions...
            $table->text('goodfor')->nullable();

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
        Schema::dropIfExists('populer_styles');
    }
};