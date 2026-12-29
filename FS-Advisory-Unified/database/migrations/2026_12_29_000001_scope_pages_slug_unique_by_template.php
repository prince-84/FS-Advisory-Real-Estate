<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            try {
                $table->dropUnique('pages_slug_unique');
            } catch (\Throwable $e) {
                // Index may already be dropped
            }
            $table->unique(['template', 'slug'], 'pages_template_slug_unique');
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            try {
                $table->dropUnique('pages_template_slug_unique');
            } catch (\Throwable $e) {
            }
            $table->unique('slug', 'pages_slug_unique');
        });
    }
};

