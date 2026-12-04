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
        Schema::create('products', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->integer('row_no')->default(0)->index();
            $table->foreignUuid('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('sku', 64)->unique();
            $table->string('npk_formula', 64)->nullable();
            $table->string('formulation_type', 64)->default('granular');
            $table->jsonb('packaging_variants')->nullable();
            $table->jsonb('nutrients')->nullable();
            $table->jsonb('application_schedules')->nullable();
            $table->foreignUuid('primary_image_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->jsonb('gallery_image_ids')->nullable();
            $table->foreignUuid('brochure_media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_translations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('locale', 5)->index();
            $table->string('name');
            $table->string('slug');
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->text('usage_instructions')->nullable();
            $table->text('safety_precautions')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();

            $table->unique(['product_id', 'locale']);
            $table->unique(['locale', 'slug']);
        });

        Schema::create('crop_product', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('crop_id')->constrained('crops')->cascadeOnDelete();
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['crop_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crop_product');
        Schema::dropIfExists('product_translations');
        Schema::dropIfExists('products');
    }
};
