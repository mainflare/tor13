<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tour_extras', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('tour_id')->unsigned();
            $table->string('code', 100)->nullable();
            $table->string('title', 255);
            $table->decimal('price_usd', 12, 2)->default(0.00);
            $table->tinyInteger('per_person')->default(1);
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->foreign('tour_id')->references('id')->on('tours')->onDelete('cascade');
            $table->index('tour_id', 'idx_extra_tour');
        });
    }
    public function down()
    {
        Schema::dropIfExists('tour_extras');
    }
};
