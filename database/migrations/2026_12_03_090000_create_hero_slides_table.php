<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->integer('row_no')->default(0)->index();
            $table->string('slide_type', 40)->default('custom');
            $table->foreignUuid('image_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->foreignUuid('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('cta_url', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('hero_slide_translations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('hero_slide_id')->constrained('hero_slides')->cascadeOnDelete();
            $table->string('locale', 5)->index();
            $table->string('badge', 160)->nullable();
            $table->string('title', 255);
            $table->string('subtitle', 1000)->nullable();
            $table->string('cta_label', 120)->nullable();
            $table->string('secondary_cta_label', 120)->nullable();
            $table->timestamps();

            $table->unique(['hero_slide_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slide_translations');
        Schema::dropIfExists('hero_slides');
    }
};
