<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trip_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained('tours')->onDelete('cascade');
            $table->string('name');
            $table->string('email');
            $table->string('nationality');
            $table->string('phone', 20);
            $table->integer('noOfAdults')->default(1);
            $table->integer('noOfChildren')->default(0);
            $table->integer('noOfInfants')->default(0);
            $table->text('message')->nullable();
            $table->string('status')->default('pending'); // pending, contacted, completed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_forms');
    }
};
