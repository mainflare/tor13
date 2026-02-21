<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tour_translations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('tour_id')->unsigned();
            $table->char('locale', 5);
            $table->string('title', 255);
            $table->string('slug', 255);
            $table->string('short_description', 1024)->nullable();
            $table->longText('long_description')->nullable();
            $table->longText('itinerary')->nullable();
            $table->json('highlights')->nullable();
            $table->string('seo_title', 255)->nullable();
            $table->string('seo_description', 512)->nullable();
            $table->dateTime('published_at')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->foreign('tour_id')->references('id')->on('tours')->onDelete('cascade');
            $table->unique(['slug', 'locale'], 'ux_tour_slug_locale');
            $table->index(['tour_id', 'locale'], 'idx_tour_locale');
            $table->fullText(['title', 'short_description', 'long_description', 'itinerary'], 'ft_tour_text');
        });
    }
    public function down()
    {
        Schema::dropIfExists('tour_translations');
    }
};
