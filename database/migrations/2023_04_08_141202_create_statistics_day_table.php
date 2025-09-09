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
        Schema::create('statistics_day', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->date('day')->nullable();
            $table->integer('newMember')->nullable()->default(0)->comment('新用户');
            $table->integer('payMember')->nullable()->default(0)->comment('消费用户');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->decimal('money', 10)->nullable()->default(0)->comment('支付金额');
            $table->decimal('sellMoney', 10)->default(0)->comment('营业额');
            $table->decimal('refundMoney', 10)->default(0)->comment('退款金额');
            $table->integer('orderCount')->default(0);
            $table->integer('pv')->default(0);
            $table->integer('uv')->default(0);
            $table->integer('ziti')->default(0)->comment('自提订单');
            $table->integer('waisong')->nullable()->default(0)->comment('外送订单');
            $table->decimal('averagePrice', 10)->nullable()->default(0);
            $table->integer('storeId')->default(0)->comment('门店id');
            $table->decimal('storedValue', 10)->default(0)->comment('储值');
            $table->decimal('sysStoredValue', 10)->default(0)->comment('系统储值');
            $table->decimal('miniStoredValue', 10)->default(0)->comment('小程序充值');
            $table->integer('StoredValueTakeout')->default(0)->comment('余额外卖单');
            $table->integer('StoredValueSelf')->default(0)->comment('余额自提单');
            $table->integer('balanceOrder')->default(0)->comment('余额支付单数');
            $table->decimal('balanceMoney', 10)->default(0)->comment('余额支付金额');
            $table->integer('miniOrder')->default(0)->comment('小程序支付单数');
            $table->decimal('miniMoney', 10)->default(0)->comment('小程序支付金额');
            $table->decimal('storedValueCapital', 10)->comment('储值金额本金');
            $table->decimal('storedValueGive', 10)->comment('储值金额赠送');
            $table->integer('refundOrder')->default(0)->comment('退款订单数');
            $table->decimal('discountMoney', 10)->default(0)->comment('优惠金额');
            $table->decimal('balanceWm', 10)->default(0)->comment('余额支付外卖金额');
            $table->decimal('balanceZt', 10)->default(0)->comment('余额支付自提金额');
            $table->decimal('balanceRefundMoney', 10)->default(0)->comment('余额退款金额');
            $table->integer('balanceRefundOrder')->default(0)->comment('余额退款单数');
            $table->decimal('zitiMoney', 10)->default(0)->comment('自提金额');
            $table->decimal('waisongMoney', 10)->default(0)->comment('外卖金额');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('statistics_day');
    }
};
