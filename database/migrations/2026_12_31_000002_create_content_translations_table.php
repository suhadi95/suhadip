<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_translations', function (Blueprint $table) {
            $table->id();
            $table->string('translatable_type', 120);
            $table->unsignedBigInteger('translatable_id');
            $table->string('locale', 5);
            $table->string('field', 64);
            $table->longText('value')->nullable();
            $table->string('status', 30)->default('manually_translated');
            $table->boolean('is_outdated')->default(false);
            $table->timestamp('translated_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['translatable_type', 'translatable_id', 'locale', 'field'],
                'content_translations_unique_entry'
            );
            $table->index(
                ['translatable_type', 'translatable_id', 'locale'],
                'content_translations_lookup_idx'
            );
            $table->index(['status', 'is_outdated'], 'content_translations_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_translations');
    }
};
