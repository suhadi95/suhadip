<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('full_name');
            $table->string('academic_prefix', 100)->nullable();
            $table->string('academic_suffix', 100)->nullable();
            $table->string('slug')->unique();
            $table->string('headline')->nullable();
            $table->string('affiliation')->nullable();
            $table->string('department')->nullable();
            $table->string('faculty')->nullable();
            $table->text('short_bio')->nullable();
            $table->longText('biography')->nullable();
            $table->string('public_email')->nullable();
            $table->string('office_location')->nullable();
            $table->string('orcid_id', 100)->nullable();
            $table->string('scopus_id', 100)->nullable();
            $table->string('sinta_id', 100)->nullable();
            $table->string('google_scholar_url')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('public_cv_path')->nullable();
            $table->string('private_cv_path')->nullable();
            $table->boolean('is_primary')->default(false)->index();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('degree_level', 50);
            $table->string('field_of_study');
            $table->string('institution');
            $table->string('location')->nullable();
            $table->unsignedSmallInteger('start_year')->nullable();
            $table->unsignedSmallInteger('end_year')->nullable();
            $table->boolean('is_current')->default(false);
            $table->string('thesis_title')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->index(['profile_id', 'sort_order']);
        });

        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('title');
            $table->string('organization');
            $table->string('experience_type', 50)->default('academic');
            $table->string('location')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->index(['profile_id', 'sort_order']);
        });

        Schema::create('academic_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('position_title');
            $table->string('rank_grade', 100)->nullable();
            $table->string('institution');
            $table->date('tmt_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->string('decree_number')->nullable();
            $table->string('private_decree_path')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->index(['profile_id', 'tmt_date']);
        });

        Schema::create('expertises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->string('category', 100)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->unique(['profile_id', 'slug']);
            $table->index(['profile_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expertises');
        Schema::dropIfExists('academic_positions');
        Schema::dropIfExists('experiences');
        Schema::dropIfExists('educations');
        Schema::dropIfExists('profiles');
    }
};
