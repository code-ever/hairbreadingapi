<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();

            $table->json('images');

            $table->string('title');
            $table->text('description')->nullable();

            $table->decimal('amount', 10, 2);
            $table->decimal('discount', 10, 2)->nullable();

            $table->string('stylename');
            $table->string('timetofinish');

            $table->string('bestfor')->nullable();

            // cached counters
            $table->integer('likes')->default(0);
            $table->integer('views')->default(0);

            $table->enum('status', ['publish', 'unpublish'])->default('unpublish');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};