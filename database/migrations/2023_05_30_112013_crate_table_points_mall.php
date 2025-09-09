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
        Schema::create('points_mall', function (Blueprint $table) {
            $table->comment('积分商城商品表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('sort')->default(0)->comment('排序');
            $table->tinyInteger('product_type')->nullable()->comment('商品类型');
            $table->integer('type_id')->nullable()->comment('商品分类ID')->index('index_type_id');
            $table->string('name')->nullable()->comment('商品名称')->index('index_name');
            $table->string('introduction')->nullable()->comment('商品简介');
            $table->string('icon')->nullable()->comment('商品图片');
            $table->decimal('original_price',10,2)->nullable()->comment('商品原价');
            $table->integer('stock')->nullable()->comment('商品库存');
            $table->integer('sales')->nullable()->comment('商品销量');
            $table->integer('integral')->nullable()->comment('兑换积分');
            $table->decimal('money',10,2)->nullable()->comment('兑换现金');
            $table->tinyInteger('limit_type')->nullable()->comment('限制开关');
            $table->integer('limit_num')->nullable()->comment('限制人数');
            $table->tinyInteger('delivery_switch')->nullable()->comment('快递配送开关1开启2关闭');
            $table->decimal('delivery_fee',10,2)->nullable()->comment('配送费');
            $table->tinyInteger('self_switch')->nullable()->comment('自提开关1开启2关闭');
            $table->tinyInteger('hot_switch')->nullable()->comment('热门商品1是 2不是');
            $table->tinyInteger('display')->nullable()->comment('商品状态1启用2禁用');
            $table->timestamps();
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
        Schema::dropIfExists('points_mall');
    }
};
