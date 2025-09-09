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
        Schema::dropIfExists('points_mall_order');
        Schema::create('points_mall_order', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('score')->default(0)->index('index_score');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('storeId')->default(0)->index('index_storeId');
            $table->text('address')->nullable()->comment("收货地址");
            $table->string('orderSn')->nullable(0)->index('index_orderSn');
            $table->integer('points')->default(0);
            $table->decimal('money',10,2)->default(0)->comment('金额');
            $table->string('deliveryName')->nullable(0);
            $table->string('deliverySn')->nullable(0);
            $table->integer('goodsId')->nullable()->comment("兑换商品");
            $table->text('goods')->nullable()->comment("兑换商品");
            $table->integer('scene')->default(6)->comment('场景值');
            $table->integer('diningType')->default(0)->comment('1:自提2快递');
            $table->integer('state')->default(6)->comment('场景值');
            $table->timestamp('payTime')->nullable()->comment('支付时间');
            $table->timestamp('deliveryTime')->nullable()->comment('配送时间');
            $table->timestamp('completionTime')->nullable()->comment('完成时间');
            $table->timestamp('afterSaleTime')->nullable()->comment('售后时间');
            $table->timestamp('afterSaleCompletion')->nullable()->comment('售后完成时间');
            $table->decimal('refundMoney', 10)->default(0);
            $table->integer('refundState');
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
        Schema::dropIfExists('table_points_mall_order');
    }
};
