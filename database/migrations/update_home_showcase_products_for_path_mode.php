<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
            $table->string('name')->nullable()->after('product_id');
            $table->string('description')->nullable()->after('name');
            $table->integer('cost')->nullable()->after('description');
            $table->string('img')->nullable()->after('cost');
        });

        DB::statement('ALTER TABLE home_showcase_products MODIFY product_id INT NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('ALTER TABLE home_showcase_products MODIFY product_id INT NOT NULL');

        Schema::table('home_showcase_products', function (Blueprint $table) {
            $table->dropColumn(['name', 'description', 'cost', 'img']);
        });
    }
};
