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
        Schema::dropIfExists('order_bill');
        Schema::create('order_bill', function (Blueprint $table) {
            $table->id();
            $table->string('orderSn')->nullable()->comment('订单编号')->index('index_orderSn');
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('storeId')->default(0)->comment('门店id')->index('index_storeId');
            $table->integer('userId')->default(0)->comment('用户id')->index('index_userId');
            $table->integer('payChannel')->default(0)->comment('支付对象 1 店铺 2 门店');
            $table->integer('payType')->default(0)->comment('支付方式');
            $table->text('rateConfig')->nullable()->comment('抽佣比例');
            $table->decimal('orderMoney', 10, 2)->default(0)->comment('订单金额');
            $table->decimal('refundMoney', 10, 2)->default(0)->comment('订单退款金额');
            $table->decimal('goodsMoney', 10, 2)->default(0)->comment('商品抽佣');
            $table->decimal('boxMoney', 10, 2)->default(0)->comment('包装费抽佣');
            $table->decimal('deliveryMoney', 10, 2)->default(0)->comment('配送费抽佣');
            $table->decimal('serverMoney', 10, 2)->default(0)->comment('总服务费');
            $table->decimal('storeMoney', 10, 2)->default(0)->comment('门店所得');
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
        Schema::dropIfExists('order_bill');
    }
};
