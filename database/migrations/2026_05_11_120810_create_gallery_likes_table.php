<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_likes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('gallery_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('device_id');

            $table->timestamps();

            // only one like per device per gallery
            $table->unique(['gallery_id', 'device_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_likes');
    }
};