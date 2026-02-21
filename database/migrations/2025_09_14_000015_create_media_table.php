<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('media', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->char('uuid', 36);
            $table->string('model_type', 191)->nullable();
            $table->string('file_name', 191);
            $table->string('disk', 50);
            $table->string('path', 1024);
            $table->bigInteger('size')->unsigned();
            $table->string('mime_type', 100)->nullable();
            $table->string('collection_name', 100)->nullable();
            $table->integer('order_index')->default(0);
            $table->json('custom_properties')->nullable();
            $table->json('generated_conversions')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->unique('uuid', 'ux_media_uuid');
            $table->index('collection_name', 'idx_media_collection');
            $table->index('model_type', 'idx_media_model_type');
        });
    }
    public function down()
    {
        Schema::dropIfExists('media');
    }
};
