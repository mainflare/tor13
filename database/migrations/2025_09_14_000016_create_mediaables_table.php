<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('mediaables', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('media_id')->unsigned();
            $table->string('model_type', 191);
            $table->bigInteger('model_id')->unsigned();
            $table->integer('order_index')->default(0);
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->foreign('media_id')->references('id')->on('media')->onDelete('cascade');
            $table->index(['model_type', 'model_id'], 'idx_mediaables_model');
            $table->index('media_id', 'idx_mediaables_media');
        });
    }
    public function down()
    {
        Schema::dropIfExists('mediaables');
    }
};
