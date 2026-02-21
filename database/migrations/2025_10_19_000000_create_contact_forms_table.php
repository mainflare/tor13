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
        Schema::create('contact_forms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('nationality');
            $table->string('phone', 20);
            $table->date('arrival_date')->nullable();
            $table->date('departure_date')->nullable();
            $table->integer('noOfAdults')->default(2);
            $table->integer('noOfChildren')->default(0);
            $table->integer('noOfInfants')->default(0);
            $table->string('destination')->nullable();
            $table->boolean('flight_offer')->default(false);
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_forms');
    }
};
