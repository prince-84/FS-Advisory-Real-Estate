<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('subtitle')->default('ADVISORY FIRST. ALWAYS.');
            $table->string('title_line1')->default('BETTER ADVICE.');
            $table->string('title_line2_accent')->default('STRONGER DECISIONS.');
            $table->string('title_line3')->default('LASTING VALUE.');
            $table->text('description')->nullable();
            $table->string('primary_cta_text')->default('BOOK CONSULTATION');
            $table->string('primary_cta_link')->default('#book-consultation');
            $table->string('secondary_cta_text')->default('EXPLORE OPPORTUNITIES');
            $table->string('secondary_cta_link')->default('#opportunities');
            $table->string('image_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
