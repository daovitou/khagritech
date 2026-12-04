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
        Schema::create('dealers', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->integer('row_no')->default(0)->index();
            $table->string('province', 120)->index();
            $table->string('district', 120)->nullable();
            $table->string('phone', 50);
            $table->string('telegram', 120)->nullable();
            $table->string('email')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('map_url', 500)->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('dealer_translations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('dealer_id')->constrained('dealers')->cascadeOnDelete();
            $table->string('locale', 5)->index();
            $table->string('name');
            $table->string('slug');
            $table->text('address');
            $table->string('working_hours')->nullable();
            $table->text('notes')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();

            $table->unique(['dealer_id', 'locale']);
            $table->unique(['locale', 'slug']);
        });

        Schema::create('inquiries', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->integer('row_no')->default(0)->index();
            $table->foreignUuid('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('inquiry_type', 40)->default('general')->index();
            $table->string('full_name');
            $table->string('phone', 50);
            $table->string('email')->nullable();
            $table->string('company_or_farm')->nullable();
            $table->string('province', 120)->nullable();
            $table->string('subject');
            $table->text('message');
            $table->string('status', 32)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->string('locale', 5)->default('km');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('activity_logs', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->integer('row_no')->default(0)->index();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 64)->index();
            $table->string('subject_type', 128)->index();
            $table->uuid('subject_id')->nullable()->index();
            $table->string('channel', 32)->default('web');
            $table->string('ip_address', 45)->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('inquiries');
        Schema::dropIfExists('dealer_translations');
        Schema::dropIfExists('dealers');
    }
};
