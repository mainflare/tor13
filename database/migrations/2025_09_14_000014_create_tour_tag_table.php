<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tour_tag', function (Blueprint $table) {
            $table->bigInteger('tour_id')->unsigned();
            $table->bigInteger('tag_id')->unsigned();
            $table->primary(['tour_id', 'tag_id']);
            $table->foreign('tour_id')->references('id')->on('tours')->onDelete('cascade');
            $table->foreign('tag_id')->references('id')->on('tags')->onDelete('cascade');
            $table->index('tag_id', 'idx_tourtag_tag');
        });
    }
    public function down()
    {
        Schema::dropIfExists('tour_tag');
    }
};
