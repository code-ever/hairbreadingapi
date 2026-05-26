<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('video_galleries', function (Blueprint $table) {

            // store all liked device ids
            $table->json('liked_devices')
                ->nullable()
                ->after('likes');

        });
    }

    public function down(): void
    {
        Schema::table('video_galleries', function (Blueprint $table) {

            $table->dropColumn('liked_devices');

        });
    }
};