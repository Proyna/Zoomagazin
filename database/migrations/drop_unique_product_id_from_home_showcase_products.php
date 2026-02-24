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
        Schema::table('home_showcase_products', function (Blueprint $table) {
            $table->dropUnique('home_showcase_products_product_id_unique');
            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('home_showcase_products', function (Blueprint $table) {
            $table->dropIndex('home_showcase_products_product_id_index');
            $table->unique('product_id');
        });
    }
};
