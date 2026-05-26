<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_gallery_items', function (Blueprint $table) {
            $table->id();

            // 🔥 LINK TO MAIN GALLERY
            $table->foreignId('video_gallery_id')
                ->constrained()
                ->onDelete('cascade');

            // 🎥 VIDEO FILE PATH
            $table->string('video');

            // OPTIONAL: ordering (important for Jumia-style slider)
            $table->integer('position')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_gallery_items');
    }
};