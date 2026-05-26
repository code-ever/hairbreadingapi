<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('styles', function (Blueprint $table) {
            $table->id();

            // 👇 unique identifier used in frontend (knotless, boho, etc)
            $table->string('slug')->unique();

            $table->string('title');

            // 👇 pricing system
            $table->decimal('amount', 10, 2);
            $table->integer('discount')->nullable()->default(0);

            // 👇 extra info for UI
            $table->string('timetofinish')->nullable();
            $table->string('bestfor')->nullable();

            // 👇 business logic
            $table->boolean('hair_included')->default(true);

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('styles');
    }
};