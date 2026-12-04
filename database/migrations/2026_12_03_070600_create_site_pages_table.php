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
        Schema::create('site_pages', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->integer('row_no')->default(0)->index();
            $table->string('page_key', 64)->unique();
            $table->boolean('is_system')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->jsonb('extra_data')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('site_page_translations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('site_page_id')->constrained('site_pages')->cascadeOnDelete();
            $table->string('locale', 5)->index();
            $table->string('title');
            $table->string('slug');
            $table->string('subtitle', 1000)->nullable();
            $table->text('content')->nullable();
            $table->jsonb('sections')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();

            $table->unique(['site_page_id', 'locale']);
            $table->unique(['locale', 'slug']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_page_translations');
        Schema::dropIfExists('site_pages');
    }
};
