<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('social_links', function (Blueprint $table): void {
            $table->string('icon_color', 20)->nullable()->after('icon');
        });
    }

    public function down(): void
    {
        Schema::table('social_links', function (Blueprint $table): void {
            $table->dropColumn('icon_color');
        });
    }
};
