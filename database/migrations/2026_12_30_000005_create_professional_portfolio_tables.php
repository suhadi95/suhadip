<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('editorial_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('journal_name');
            $table->string('publisher')->nullable();
            $table->string('role', 40)->default('reviewer')->index();
            $table->string('issn', 100)->nullable();
            $table->string('journal_url')->nullable();
            $table->unsignedSmallInteger('start_year')->nullable();
            $table->unsignedSmallInteger('end_year')->nullable();
            $table->boolean('is_current')->default(false);
            $table->string('period_label', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('evidence_url')->nullable();
            $table->string('private_evidence_path')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('intellectual_properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('ip_type', 40)->index();
            $table->string('application_number', 120)->nullable();
            $table->string('certificate_number', 120)->nullable();
            $table->date('application_date')->nullable();
            $table->date('grant_date')->nullable();
            $table->string('legal_status', 40)->default('filed')->index();
            $table->string('creator');
            $table->string('rights_holder')->nullable();
            $table->text('contribution')->nullable();
            $table->string('official_url')->nullable();
            $table->string('public_certificate_path')->nullable();
            $table->string('private_certificate_path')->nullable();
            $table->boolean('show_certificate_publicly')->default(false);
            $table->boolean('featured')->default(false)->index();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('certifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('record_type', 40)->default('certification')->index();
            $table->string('title');
            $table->string('issuer');
            $table->string('credential_number', 150)->nullable();
            $table->string('credential_url')->nullable();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->boolean('does_not_expire')->default(false);
            $table->text('description')->nullable();
            $table->string('private_certificate_path')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('awards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('awarding_body');
            $table->string('award_level', 50)->nullable();
            $table->unsignedSmallInteger('award_year')->nullable()->index();
            $table->date('award_date')->nullable();
            $table->text('description')->nullable();
            $table->string('evidence_url')->nullable();
            $table->string('private_evidence_path')->nullable();
            $table->boolean('featured')->default(false)->index();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('awards');
        Schema::dropIfExists('certifications');
        Schema::dropIfExists('intellectual_properties');
        Schema::dropIfExists('editorial_experiences');
    }
};
