<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('country_translations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('country_id')->unsigned();
            $table->char('locale', 5);
            $table->string('name', 191);
            $table->string('title', 255);
            $table->string('slug', 191);
            $table->text('description')->nullable();
            $table->string('seo_title', 255)->nullable();
            $table->string('seo_description', 512)->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade');
            $table->unique(['slug', 'locale'], 'ux_country_slug_locale');
            $table->index(['country_id', 'locale'], 'idx_country_locale');
        });
    }
    public function down()
    {
        Schema::dropIfExists('country_translations');
    }
};
