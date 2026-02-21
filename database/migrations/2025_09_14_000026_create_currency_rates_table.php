<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('currency_rates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->char('code', 3);
            $table->decimal('rate_to_usd', 18, 10);
            $table->string('source', 100)->nullable();
            $table->dateTime('fetched_at');
            $table->dateTime('created_at')->nullable();
            $table->foreign('code')->references('code')->on('currencies')->onDelete('cascade');
            $table->index(['code', 'fetched_at'], 'idx_currency_fetched');
        });
    }
    public function down()
    {
        Schema::dropIfExists('currency_rates');
    }
};
