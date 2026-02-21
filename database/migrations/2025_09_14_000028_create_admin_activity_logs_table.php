<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('admin_activity_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('admin_user_id')->unsigned();
            $table->string('action', 191);
            $table->string('model_type', 191)->nullable();
            $table->bigInteger('model_id')->unsigned()->nullable();
            $table->json('meta')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->foreign('admin_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index('admin_user_id', 'idx_adminlog_user');
            $table->index(['model_type', 'model_id'], 'idx_adminlog_model');
        });
    }
    public function down()
    {
        Schema::dropIfExists('admin_activity_logs');
    }
};
