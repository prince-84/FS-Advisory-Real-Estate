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
        // 1. Create global_sections table
        if (!Schema::hasTable('global_sections')) {
            Schema::create('global_sections', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('section_key')->unique();
                $table->string('category')->nullable()->default('Home Page');
                $table->string('screenshot')->nullable();
                $table->string('blade_view')->nullable();
                $table->text('description')->nullable();
                $table->integer('order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 2. Add global_sections column to pages table
        if (Schema::hasTable('pages') && !Schema::hasColumn('pages', 'global_sections')) {
            Schema::table('pages', function (Blueprint $table) {
                $table->json('global_sections')->nullable()->after('canonical_url');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('global_sections');

        if (Schema::hasTable('pages') && Schema::hasColumn('pages', 'global_sections')) {
            Schema::table('pages', function (Blueprint $table) {
                $table->dropColumn('global_sections');
            });
        }
    }
};
