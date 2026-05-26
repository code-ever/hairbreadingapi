<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('video_gallery_likes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('video_gallery_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('device_id'); // or IP address

            $table->timestamps();

            $table->unique(['video_gallery_id', 'device_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('video_gallery_likes');
    }
};