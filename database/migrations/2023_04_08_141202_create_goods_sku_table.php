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
        Schema::create('goods_sku', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('sort')->default(0)->comment('排序');
            $table->string('specName')->nullable()->comment('编码');
            $table->string('specMd5')->default('')->unique('index_specMd5')->comment('编码');
            $table->integer('type')->default(1)->comment('商品类型:1单规格,2多规格');
            $table->integer('uniacid')->default(0)->comment('平台Id');
            $table->integer('spuId')->default(0)->comment('spuId');
            $table->decimal('price')->default(0)->comment('销售价');
            $table->decimal('linePrice')->default(0)->comment('划线价');
            $table->decimal('costPrice')->default(0)->comment('成本价');
            $table->integer('inventory')->default(0)->comment('库存');
            $table->integer('component')->default(0)->comment('分量');
            $table->integer('dayFilling')->default(0)->comment('次日补齐');
            $table->string('barcode')->nullable()->comment('条码');
            $table->string('sn')->nullable()->comment('编码');
            $table->timestamps();
            $table->softDeletes();
            $table->decimal('boxMoney', 10)->default(0);
            $table->integer('state')->default(1);
            $table->integer('sales')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('goods_sku');
    }
};
