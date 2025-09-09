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
        Schema::create('recipe_goods_sku', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('uniacid')->default(0)->comment('店铺id');
            $table->integer('recipeId')->default(0)->comment('模板id');
            $table->integer('spuId')->default(0)->comment('商品id');
            $table->string('specMd5')->nullable()->index('index_specMd5')->comment('specMd5');
            $table->integer('inventory')->default(0)->comment('库存');
            $table->decimal('price', 10)->default(0)->comment('价格');
            $table->integer('state')->default(1)->comment('状态:1上架2下架');
            $table->timestamps();
            $table->integer('type')->default(1)->comment('1外卖2店内');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('recipe_goods_sku');
    }
};
