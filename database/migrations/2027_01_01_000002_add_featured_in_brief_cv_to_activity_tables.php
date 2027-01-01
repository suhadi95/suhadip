<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'experiences',
        'editorial_experiences',
        'courses',
        'teaching_activities',
        'researches',
        'community_services',
        'funding_grants',
        'publications',
        'intellectual_properties',
        'certifications',
        'awards',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $tableName) {
            if (! Schema::hasColumn($tableName, 'featured_in_brief_cv')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->boolean('featured_in_brief_cv')->default(false)->index();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $tableName) {
            if (Schema::hasColumn($tableName, 'featured_in_brief_cv')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName): void {
                    $table->dropIndex("{$tableName}_featured_in_brief_cv_index");
                    $table->dropColumn('featured_in_brief_cv');
                });
            }
        }
    }
};
