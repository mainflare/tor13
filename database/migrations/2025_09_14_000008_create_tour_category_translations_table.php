<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tour_category_translations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('category_id')->unsigned();
            $table->char('locale', 5);
            $table->string('name', 191);
            $table->string('slug', 191);
            $table->text('description')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->foreign('category_id')->references('id')->on('tour_categories')->onDelete('cascade');
            $table->unique(['slug', 'locale'], 'ux_category_slug_locale');
            $table->index(['category_id', 'locale'], 'idx_category_locale');
        });
    }
    public function down()
    {
        Schema::dropIfExists('tour_category_translations');
    }
};
