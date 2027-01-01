<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->string('download_cv_mode', 16)->default('full')->after('default_cv_mode');
            $table->string('generated_cv_id_path')->nullable()->after('download_cv_mode');
            $table->string('generated_cv_en_path')->nullable()->after('generated_cv_id_path');
            $table->timestamp('generated_cv_updated_at')->nullable()->after('generated_cv_en_path');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'download_cv_mode',
                'generated_cv_id_path',
                'generated_cv_en_path',
                'generated_cv_updated_at',
            ]);
        });
    }
};
