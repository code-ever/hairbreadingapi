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
        Schema::create('happycustomers', function (Blueprint $table) {
            $table->id();

            // customer name
            $table->string('name')->nullable();

            // customer review/testimony
            $table->text('testimony')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('happycustomers');
    }
};