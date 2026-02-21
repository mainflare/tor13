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
        Schema::table('trip_forms', function (Blueprint $table) {
            $table->date('arrival_date')->nullable()->after('phone');
            $table->date('departure_date')->nullable()->after('arrival_date');
            $table->string('destinations')->nullable()->after('departure_date');
            $table->string('budget')->nullable()->after('noOfInfants');
            $table->boolean('flight_offer')->default(false)->after('budget');
            $table->text('message')->nullable()->change();
            $table->unsignedBigInteger('tour_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trip_forms', function (Blueprint $table) {
            $table->dropColumn(['arrival_date', 'departure_date', 'destinations', 'budget', 'flight_offer']);
            $table->text('message')->nullable(false)->change();
            $table->unsignedBigInteger('tour_id')->nullable(false)->change();
        });
    }
};
