<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('redirects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('source_path', 2048);
            $table->string('target_path', 2048);
            $table->smallInteger('status_code')->default(301);
            $table->tinyInteger('active')->default(1);
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->unique('source_path', 'ux_redirect_source');
        });
    }
    public function down()
    {
        Schema::dropIfExists('redirects');
    }
};
