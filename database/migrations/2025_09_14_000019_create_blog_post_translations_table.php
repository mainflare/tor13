<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('blog_post_translations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('blog_post_id')->unsigned();
            $table->char('locale', 5);
            $table->string('title', 255);
            $table->string('slug', 255);
            $table->string('excerpt', 1024)->nullable();
            $table->longText('content')->nullable();
            $table->string('seo_title', 255)->nullable();
            $table->string('seo_description', 512)->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->foreign('blog_post_id')->references('id')->on('blog_posts')->onDelete('cascade');
            $table->unique(['slug', 'locale'], 'ux_blog_slug_locale');
            $table->index(['blog_post_id', 'locale'], 'idx_blog_locale');
            $table->fullText(['title', 'excerpt', 'content'], 'ft_blog_text');
        });
    }
    public function down()
    {
        Schema::dropIfExists('blog_post_translations');
    }
};
