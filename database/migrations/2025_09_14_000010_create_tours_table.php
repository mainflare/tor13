<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tours', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('destination_id')->unsigned();
            $table->bigInteger('category_id')->unsigned()->nullable();
            $table->decimal('base_price_usd', 12, 2)->default(0.00);
            $table->decimal('duration_days')->unsigned()->nullable();
            $table->smallInteger('min_group_size')->unsigned()->nullable();
            $table->smallInteger('max_group_size')->unsigned()->nullable();
            $table->tinyInteger('featured')->default(0);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->decimal('avg_rating', 3, 2)->default(0.00);
            $table->integer('review_count')->unsigned()->default(0);
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->foreign('destination_id')->references('id')->on('destinations')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('tour_categories')->onDelete('set null');
            $table->index('destination_id', 'idx_tour_destination');
            $table->index('category_id', 'idx_tour_category');
            $table->index('status', 'idx_tour_status');
            $table->index('base_price_usd', 'idx_tour_price');
            $table->index('duration_days', 'idx_tour_duration');
            $table->index('featured', 'idx_tour_featured');
        });
    }
    public function down()
    {
        Schema::dropIfExists('tours');
    }
};
