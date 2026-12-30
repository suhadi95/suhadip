<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('digital_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('project_type', 40)->default('web_app')->index();
            $table->text('summary');
            $table->longText('description')->nullable();
            $table->string('role', 150)->nullable();
            $table->text('team_description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedSmallInteger('release_year')->nullable()->index();
            $table->string('version', 50)->nullable();
            $table->json('platforms')->nullable();
            $table->json('technology_stack')->nullable();
            $table->string('development_status', 40)->default('active');
            $table->string('deployment_environment', 40)->default('local_only')->index();
            $table->string('access_mode', 40)->default('public')->index();
            $table->string('portfolio_visibility', 30)->default('public')->index();
            $table->string('app_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('repository_url')->nullable();
            $table->boolean('is_repository_public')->default(false);
            $table->string('documentation_url')->nullable();
            $table->string('featured_image_path')->nullable();
            $table->boolean('featured')->default(false)->index();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('digital_project_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('digital_project_id')->constrained('digital_projects')->cascadeOnDelete();
            $table->string('name');
            $table->string('role', 100)->default('Pengembang');
            $table->string('affiliation')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['digital_project_id', 'sort_order']);
        });

        Schema::create('digital_project_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('digital_project_id')->constrained('digital_projects')->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->string('caption')->nullable();
            $table->string('alt_text')->nullable();
            $table->string('file_path');
            $table->string('media_type', 40)->default('screenshot');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['digital_project_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digital_project_media');
        Schema::dropIfExists('digital_project_members');
        Schema::dropIfExists('digital_projects');
    }
};
