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
        Schema::table('page_seos', function (Blueprint $table) {
            $table->string('schema_type')->nullable()->after('robots');
            $table->boolean('include_featured_tours')->default(false)->after('schema_type');
        });

        Schema::table('page_seo_translations', function (Blueprint $table) {
            $table->json('json_ld')->nullable()->after('og_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_seo_translations', function (Blueprint $table) {
            $table->dropColumn('json_ld');
        });

        Schema::table('page_seos', function (Blueprint $table) {
            $table->dropColumn(['schema_type', 'include_featured_tours']);
        });
    }
};
