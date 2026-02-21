<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('destination_translations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('destination_id')->unsigned();
            $table->char('locale', 5);
            $table->string('name', 191);
            $table->string('slug', 191);
            $table->text('description')->nullable();
            $table->string('seo_title', 255)->nullable();
            $table->string('seo_description', 512)->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->foreign('destination_id')->references('id')->on('destinations')->onDelete('cascade');
            $table->unique(['slug', 'locale'], 'ux_destination_slug_locale');
            $table->index(['destination_id', 'locale'], 'idx_destination_locale');
        });
    }
    public function down()
    {
        Schema::dropIfExists('destination_translations');
    }
};
