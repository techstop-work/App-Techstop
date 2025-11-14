<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('seo_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('page_url');
            $table->integer('title_length')->default(0);
            $table->integer('meta_description_length')->default(0);
            $table->integer('h1_count')->default(0);
            $table->integer('internal_links')->default(0);
            $table->integer('external_links')->default(0);
            $table->integer('images_without_alt')->default(0);
            $table->decimal('page_load_time', 5, 2)->default(0);
            $table->boolean('mobile_friendly')->default(false);
            $table->boolean('ssl_enabled')->default(false);
            $table->integer('score')->default(0);
            $table->timestamp('checked_at');
            $table->timestamps();
            
            $table->unique('page_url');
        });
    }

    public function down()
    {
        Schema::dropIfExists('seo_metrics');
    }
};