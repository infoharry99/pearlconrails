<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('blogs')) {
            return;
        }

        Schema::table('blogs', function (Blueprint $table) {
            if (!Schema::hasColumn('blogs', 'meta_title')) {
                $table->string('meta_title', 255)->nullable()->after('is_active');
            }
            if (!Schema::hasColumn('blogs', 'seo_keywords')) {
                $table->text('seo_keywords')->nullable()->after('meta_title');
            }
            if (!Schema::hasColumn('blogs', 'geo_region')) {
                $table->string('geo_region', 50)->nullable()->after('seo_keywords');
            }
            if (!Schema::hasColumn('blogs', 'geo_place_name')) {
                $table->string('geo_place_name', 120)->nullable()->after('geo_region');
            }
            if (!Schema::hasColumn('blogs', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('geo_place_name');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('blogs')) {
            return;
        }

        Schema::table('blogs', function (Blueprint $table) {
            foreach (['meta_description', 'geo_place_name', 'geo_region', 'seo_keywords', 'meta_title'] as $col) {
                if (Schema::hasColumn('blogs', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
