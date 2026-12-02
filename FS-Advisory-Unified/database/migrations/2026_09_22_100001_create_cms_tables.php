<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Pages table
        Schema::create('pages', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g. core-home, core-services
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('status', ['Published', 'Draft'])->default('Published');
            $table->string('template')->default('Custom');
            $table->boolean('is_fixed')->default(false);
            $table->string('author')->default('FS Core System');
            $table->string('last_edited')->nullable();
            $table->timestamps();
        });

        // 2. Page Blocks table
        Schema::create('page_blocks', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g. serv-hero, serv-disciplines
            $table->string('page_id');
            $table->foreign('page_id')->references('id')->on('pages')->onDelete('cascade');
            $table->string('type')->default('section'); // text, image, button, section
            $table->string('section_key')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->integer('order')->default(0);
            $table->json('content'); // JSON storing sectionName, title, subtitle, body, items, images, banner fields, etc.
            $table->timestamps();
        });

        // 3. Media Files table
        Schema::create('media_files', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->string('url');
            $table->string('size')->nullable();
            $table->string('type')->nullable();
            $table->string('uploaded_at')->nullable();
            $table->timestamps();
        });

        // 4. Site Settings table
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_blocks');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('media_files');
        Schema::dropIfExists('site_settings');
    }
};
