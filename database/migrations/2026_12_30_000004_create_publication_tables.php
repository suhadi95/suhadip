<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('slug')->unique();
            $table->string('affiliation')->nullable();
            $table->string('orcid_id', 100)->nullable();
            $table->string('scopus_id', 100)->nullable();
            $table->string('google_scholar_url')->nullable();
            $table->boolean('is_owner')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('publication_type', 40)->default('journal_article')->index();
            $table->unsignedSmallInteger('publication_year')->index();
            $table->date('publication_date')->nullable();
            $table->string('journal_or_publisher')->nullable();
            $table->string('volume', 50)->nullable();
            $table->string('issue', 50)->nullable();
            $table->string('pages', 50)->nullable();
            $table->string('doi')->nullable()->index();
            $table->string('isbn_issn', 100)->nullable();
            $table->string('indexing_label', 100)->nullable();
            $table->boolean('is_indexing_verified')->default(false);
            $table->string('official_url')->nullable();
            $table->string('pdf_url')->nullable();
            $table->text('abstract')->nullable();
            $table->boolean('show_abstract_publicly')->default(true);
            $table->boolean('featured')->default(false)->index();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('publication_authors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publication_id')->constrained('publications')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('authors')->cascadeOnDelete();
            $table->unsignedInteger('author_order')->default(1);
            $table->string('author_role', 100)->nullable();
            $table->boolean('is_corresponding')->default(false);
            $table->timestamps();

            $table->unique(['publication_id', 'author_id']);
            $table->index(['publication_id', 'author_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publication_authors');
        Schema::dropIfExists('publications');
        Schema::dropIfExists('authors');
    }
};
