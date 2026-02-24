<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('home_showcase_products', function (Blueprint $table) {
            $table->id();
            $table->integer('product_id');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique('product_id');
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('home_showcase_products');
    }
};
