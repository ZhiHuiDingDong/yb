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
        Schema::table('recipe_goods_sku', function (Blueprint $table) {
            if (!Schema::hasColumn('recipe_goods_sku', 'selfPriceSwitch')) {
                $table->integer('selfPriceSwitch')->default(0)->comment('独立价格');
            }
            if (!Schema::hasColumn('recipe_goods_sku', 'selfInventorySwitch')) {
                $table->integer('selfInventorySwitch')->default(0)->comment('独立库存');
            }
            if (!Schema::hasColumn('recipe_goods_sku', 'inStorePrice')) {
                $table->decimal('inStorePrice',10,2)->default(0)->comment('独立库存');
            }
            if (!Schema::hasColumn('recipe_goods_sku', 'inStoreInventory')) {
                $table->integer('inStoreInventory')->default(0)->comment('独立库存');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
