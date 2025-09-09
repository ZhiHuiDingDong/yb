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
        Schema::create('store_goods_sku', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('uniacid')->nullable()->default(0);
            $table->integer('recipeId')->default(0);
            $table->integer('storeId')->default(0);
            $table->integer('spuId')->default(0);
            $table->string('specMd5')->index('index_specMd5');
            $table->integer('inventory');
            $table->decimal('price', 10)->default(0);
            $table->integer('state')->default(0);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent();
            $table->integer('type')->default(1);
            $table->integer('sort')->default(0);
            $table->softDeletes();
            $table->integer('surplusInventory')->default(0);
            $table->integer('dayFilling')->default(0)->comment('次日制满');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('store_goods_sku');
    }
};
