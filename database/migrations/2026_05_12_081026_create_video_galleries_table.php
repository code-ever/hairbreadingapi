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
        Schema::create('video_galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // MAIN CONTENT
            $table->string('title');
            $table->text('description')->nullable();

            // MEDIA
            $table->string('video')->nullable(); // video URL or file path

            // PRICING
            $table->decimal('amount', 10, 2);
            $table->decimal('discount', 10, 2)->nullable();

            // DETAILS
            $table->string('timetofinish')->nullable(); // e.g. 2–6 hours
            $table->string('goodfor')->nullable();

            // ENGAGEMENT
            $table->unsignedBigInteger('likes')->default(0);
            $table->unsignedBigInteger('views')->default(0);

            // STATUS
            $table->enum('status', ['publish', 'unpublish'])->default('publish');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('video_galleries');
    }
};