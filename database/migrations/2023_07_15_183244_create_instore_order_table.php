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
        Schema::dropIfExists('instore_order');
        Schema::dropIfExists('inStore_order');
        Schema::create('inStore_order', function (Blueprint $table) {
            $table->comment('');
            $table->bigInteger('id', true);
            $table->string('orderSn', 50)->nullable()->unique('orderSn');
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('storeId')->default(0)->index('index_storeId');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('diningType')->comment('1多人点餐2堂食快餐3店内自提');
            $table->integer('scene')->default(0)->comment('1多人点餐2堂食快餐');
            $table->decimal('boxMoney', 10)->comment('包装费');
            $table->decimal('money', 10)->default(0)->comment('订单应付金额');
            $table->timestamp('serverTime')->nullable()->comment('预约时间');
            $table->decimal('sellMoney', 10)->default(0)->comment('原价');
            $table->integer('source')->comment('来源');
            $table->integer('state')->default(0)->comment('0已关闭1待支付2已支付6已完成7申请退款8已退款');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
            $table->string('pickNo', 50)->comment('取单号');
            $table->string('notes', 255)->nullable()->comment('订单备注');
            $table->string('storeNotes', 255)->nullable()->comment('商家备注');
            $table->timestamp('payTime')->nullable()->comment('支付时间');
            $table->timestamp('receiveTime')->nullable()->comment('接单时间');
            $table->timestamp('completionTime')->nullable()->comment('完成时间');
            $table->timestamp('afterSaleTime')->nullable()->comment('售后时间');
            $table->timestamp('afterSaleCompletion')->nullable()->comment('售后完成时间');
            $table->integer('isBill')->default(0)->comment('是否出账0未出账1已出账');
            $table->timestamp('billTime')->nullable()->comment('出账时间');
            $table->timestamp('expiredTime')->nullable();
            $table->integer('beforRefundState')->default(0)->comment('申请退款之前状态');
            $table->string('userRefundNotes', 255)->nullable();
            $table->string('shopRefundNotes', 255)->nullable()->comment('商家退款备注');
            $table->decimal('refundMoney', 10)->default(0);
            $table->integer('refundState');
            $table->integer('integral')->comment('赠送积分');
            $table->integer('exp')->comment('赠送成长值');
            $table->decimal('materialMoney', 10)->default(0)->comment('加料商品');
            $table->integer('goodsNum')->default(0)->comment('商品数量');
            $table->string('mobile', 20)->nullable();
            $table->integer('autoReceive')->default(0)->comment('自动接单');
            $table->integer('receivePrint')->default(0)->comment('接单后是否打印');
            $table->string('refundCause', 200)->nullable()->comment('退款原因');
            $table->string('refundNotes', 200)->nullable()->comment('退款备注');
            $table->integer('changeBeforState')->default(0)->comment('每次修改前的状态');
            $table->string('pickFix')->nullable()->comment('取单号前缀');
            $table->decimal('discountMoney')->default(0)->comment('订单优惠金额');
            $table->decimal('goodsMoney', 10)->default(0)->comment('商品价格');
            $table->integer('couponId')->default(0)->comment('优惠券id');
            $table->integer('payGiftId')->default(0)->comment('支付有礼活动id');
            $table->integer('collectId')->default(0)->comment('集点活动id');
            $table->integer('collectNum')->default(0)->comment('集点活动点数');
            $table->integer('tableId')->default(0)->index('index_tableId')->comment('桌码id');
            $table->integer('people')->default(0)->comment('用餐人数');
            $table->decimal('tableMoney', 10)->default(0)->comment('服务费');
            $table->string('prentOrderSn', 50)->nullable()->index('index_prentOrderSn');
            $table->integer('isPay')->default(0)->comment('是否已支付');
            $table->integer('payType')->default(0)->comment('1餐前支付2餐后支付');
            $table->integer('addNum')->default(0)->comment('第几次加菜');
            $table->decimal('payMoney', 10)->default(0)->comment('支付金额');
            $table->timestamp('makedTime')->nullable();
            $table->integer('packaging')->default(0)->comment('0店内就餐 2打包带走');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inStore_order');
    }
};
