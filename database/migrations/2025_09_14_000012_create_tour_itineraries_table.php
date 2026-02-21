<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tour_itineraries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('tour_id')->unsigned();
            $table->smallInteger('day_number')->unsigned();
            $table->string('title', 255)->nullable();
            $table->longText('content')->nullable();
            $table->string('meals', 255)->nullable();
            $table->smallInteger('sort_order')->default(0);
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->foreign('tour_id')->references('id')->on('tours')->onDelete('cascade');
            $table->index('tour_id', 'idx_itinerary_tour');
            $table->index(['tour_id', 'day_number'], 'idx_itinerary_tour_day');
        });
    }
    public function down()
    {
        Schema::dropIfExists('tour_itineraries');
    }
};
