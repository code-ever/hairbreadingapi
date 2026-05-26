<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('video_galleries', function (Blueprint $table) {

            $table->dropColumn([
                'title',
                'description',
                'amount',
                'discount',
                'timetofinish',
                'goodfor',
            ]);

        });
    }

    public function down()
    {
        Schema::table('video_galleries', function (Blueprint $table) {

            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->decimal('discount', 10, 2)->nullable();
            $table->string('timetofinish')->nullable();
            $table->string('goodfor')->nullable();

        });
    }
};