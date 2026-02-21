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
            $table->string('robots')->default('index, follow')->after('key');
        });

        Schema::table('page_seo_translations', function (Blueprint $table) {
            $table->string('og_image')->nullable()->after('keywords');
            $table->string('og_title')->nullable()->after('title');
            $table->text('og_description')->nullable()->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_seo_translations', function (Blueprint $table) {
            $table->dropColumn(['og_image', 'og_title', 'og_description']);
        });

        Schema::table('page_seos', function (Blueprint $table) {
            $table->dropColumn('robots');
        });
    }
};
