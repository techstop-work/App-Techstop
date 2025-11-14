<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('keyword_trackings', function (Blueprint $table) {
            $table->id();
            $table->string('keyword');
            $table->string('page_url');
            $table->integer('position')->nullable();
            $table->integer('search_volume')->nullable();
            $table->integer('difficulty')->nullable();
            $table->timestamp('tracked_at');
            $table->timestamps();
            
            $table->index(['keyword', 'page_url']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('keyword_trackings');
    }
};