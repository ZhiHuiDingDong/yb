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
        Schema::create('goods_log', function (Blueprint $table) {
            $table->increments('id');
            $table->string('uniacid')->comment('店铺ID');
            $table->string('storeId')->comment('门店ID');
            $table->string('spuId')->comment('商品ID');
            $table->integer('skuId')->default(1)->comment('规格ID');
            $table->string('adminId')->comment('管理员');
            $table->string('type')->nullable()->comment('1创建2修改3上架4下架5删除');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('goods_log');
    }
};
