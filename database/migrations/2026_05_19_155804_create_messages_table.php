<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            // USER INFO
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();

            // MESSAGE CONTENT
            $table->string('subject')->nullable();
            $table->text('message');

            // OPTIONAL SERVICE CONTEXT (your "style"

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('messages');
    }
};