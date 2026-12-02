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
        if (Schema::hasTable('global_sections') && !Schema::hasColumn('global_sections', 'content')) {
            Schema::table('global_sections', function (Blueprint $table) {
                $table->json('content')->nullable()->after('description');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('global_sections') && Schema::hasColumn('global_sections', 'content')) {
            Schema::table('global_sections', function (Blueprint $table) {
                $table->dropColumn('content');
            });
        }
    }
};

