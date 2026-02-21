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
        Schema::table('page_seo_translations', function (Blueprint $table) {
            $table->boolean('disable_auto_schema')->default(false)->after('json_ld');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_seo_translations', function (Blueprint $table) {
            $table->dropColumn('disable_auto_schema');
        });
    }
};
