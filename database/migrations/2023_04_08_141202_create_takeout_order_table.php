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
        Schema::create('takeout_order', function (Blueprint $table) {
            $table->comment('');
            $table->bigInteger('id', true);
            $table->string('orderSn', 50)->nullable()->unique('orderSn');
            $table->integer('uniacid')->default(0);
            $table->integer('storeId')->default(0);
            $table->integer('userId')->default(0);
            $table->string('contacts', 50)->nullable()->comment('联系人');
            $table->text('address')->nullable()->comment('地址');
            $table->integer('appointment')->default(0)->comment('0即时单1预约单');
            $table->integer('diningType')->comment('0外卖1自提2堂食');
            $table->integer('scene')->comment('1外卖2店内');
            $table->decimal('boxMoney', 10)->comment('包装费');
            $table->decimal('deliveryMoney', 10)->comment('配送费');
            $table->decimal('money', 10)->default(0)->comment('订单应付金额');
            $table->timestamp('serverTime')->nullable()->comment('预约时间');
            $table->decimal('sellMoney', 10)->default(0)->comment('原价');
            $table->integer('source')->comment('来源');
            $table->integer('state')->default(0)->comment('0已关闭1待支付2已支付待接单3已接单制作中4制作完成待配送5配送中6已完成7申请退款8已退款');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
            $table->string('pickNo', 50)->comment('取单号');
            $table->string('notes')->nullable()->comment('订单备注');
            $table->string('storeNotes')->nullable()->comment('商家备注');
            $table->timestamp('payTime')->nullable()->comment('支付时间');
            $table->timestamp('receiveTime')->nullable()->comment('接单时间');
            $table->timestamp('deliveryTime')->nullable()->comment('配送时间');
            $table->timestamp('completionTime')->nullable()->comment('完成时间');
            $table->timestamp('afterSaleTime')->nullable()->comment('售后时间');
            $table->timestamp('afterSaleCompletion')->nullable()->comment('售后完成时间');
            $table->integer('isBill')->default(0)->comment('是否出账0未出账1已出账');
            $table->timestamp('billTime')->nullable()->comment('出账时间');
            $table->timestamp('expiredTime')->nullable();
            $table->integer('beforRefundState')->default(0)->comment('申请退款之前状态');
            $table->string('userRefundNotes')->nullable();
            $table->string('shopRefundNotes')->nullable()->comment('商家退款备注');
            $table->timestamp('makedTime')->nullable()->comment('制作完成时间');
            $table->timestamp('deliveryCollTime')->nullable()->comment('配送自动呼叫时间');
            $table->decimal('refundMoney', 10)->default(0);
            $table->integer('deliveryAppointment')->default(0)->comment('配送单0即时单/1预约单');
            $table->integer('refundState');
            $table->integer('integral')->comment('赠送积分');
            $table->integer('exp')->comment('赠送成长值');
            $table->decimal('materialMoney', 10)->default(0)->comment('加料商品');
            $table->integer('goodsNum')->default(0)->comment('商品数量');
            $table->string('mobile', 20)->nullable();
            $table->timestamp('nextPrintTime')->nullable()->comment('下次打印时间');
            $table->integer('autoReceive')->default(0)->comment('自动接单');
            $table->integer('receivePrint')->default(0)->comment('接单后是否打印');
            $table->string('refundCause', 200)->nullable()->comment('退款原因');
            $table->string('refundNotes', 200)->nullable()->comment('退款备注');
            $table->integer('changeBeforState')->default(0)->comment('每次修改前的状态');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('takeout_order');
    }
};
