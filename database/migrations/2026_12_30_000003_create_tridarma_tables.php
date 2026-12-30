<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('code', 50)->nullable();
            $table->string('name');
            $table->string('slug');
            $table->string('level', 50)->nullable();
            $table->unsignedTinyInteger('credits')->nullable();
            $table->text('description')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->unique(['profile_id', 'slug']);
        });

        Schema::create('teaching_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('course_title');
            $table->string('academic_year', 20);
            $table->string('semester', 20)->default('ganjil');
            $table->string('role', 100)->default('Pengampu');
            $table->string('program_study')->nullable();
            $table->string('institution')->nullable();
            $table->text('description')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->index(['profile_id', 'academic_year']);
        });

        Schema::create('researches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('research_type', 100)->nullable();
            $table->string('scheme')->nullable();
            $table->string('role', 100)->default('Ketua');
            $table->unsignedSmallInteger('start_year')->nullable()->index();
            $table->unsignedSmallInteger('end_year')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_ongoing')->default(false);
            $table->string('funding_source')->nullable();
            $table->string('partner')->nullable();
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->text('outputs')->nullable();
            $table->string('public_url')->nullable();
            $table->boolean('featured')->default(false)->index();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('research_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_id')->constrained('researches')->cascadeOnDelete();
            $table->string('name');
            $table->string('role', 100)->default('Anggota');
            $table->string('affiliation')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['research_id', 'sort_order']);
        });

        Schema::create('community_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('service_type', 100)->nullable();
            $table->string('scheme')->nullable();
            $table->string('role', 100)->default('Ketua');
            $table->unsignedSmallInteger('start_year')->nullable()->index();
            $table->unsignedSmallInteger('end_year')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_ongoing')->default(false);
            $table->string('partner')->nullable();
            $table->string('location')->nullable();
            $table->string('funding_source')->nullable();
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->text('outputs')->nullable();
            $table->string('public_url')->nullable();
            $table->boolean('featured')->default(false)->index();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('service_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_service_id')->constrained('community_services')->cascadeOnDelete();
            $table->string('name');
            $table->string('role', 100)->default('Anggota');
            $table->string('affiliation')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['community_service_id', 'sort_order']);
        });

        Schema::create('funding_grants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->foreignId('research_id')->nullable()->constrained('researches')->nullOnDelete();
            $table->foreignId('community_service_id')->nullable()->constrained('community_services')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('grant_type', 30)->index();
            $table->string('funding_agency');
            $table->string('scheme')->nullable();
            $table->unsignedSmallInteger('award_year')->nullable()->index();
            $table->string('role', 100)->default('Ketua');
            $table->date('proposal_submitted_at')->nullable();
            $table->date('awarded_at')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('amount', 15, 2)->nullable();
            $table->string('currency', 10)->default('IDR');
            $table->boolean('show_amount_publicly')->default(false);
            $table->string('grant_status', 30)->default('proposal_submitted')->index();
            $table->text('outputs')->nullable();
            $table->string('private_contract_number')->nullable();
            $table->string('private_contract_path')->nullable();
            $table->boolean('featured')->default(false)->index();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('funding_grants');
        Schema::dropIfExists('service_members');
        Schema::dropIfExists('community_services');
        Schema::dropIfExists('research_members');
        Schema::dropIfExists('researches');
        Schema::dropIfExists('teaching_activities');
        Schema::dropIfExists('courses');
    }
};
