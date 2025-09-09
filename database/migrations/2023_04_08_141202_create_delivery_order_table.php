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
        Schema::create('delivery_order', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('storeId')->nullable()->default(0)->comment('门店id');
            $table->integer('uniacid')->default(0)->comment('店铺id');
            $table->string('orderSn', 50)->default('')->comment('订单编号');
            $table->string('deliverySn', 50)->comment('配送单编号');
            $table->integer('channel')->default(0)->comment('1 麦芽田 2 马科');
            $table->integer('deliveryType')->default(0)->comment('配送方式 1平台2商家自配送');
            $table->string('channelType', 50)->nullable()->comment('第三方配送渠道');
            $table->integer('callType')->default(0)->comment('呼叫方式 1自动呼叫 0手动呼叫');
            $table->string('thirdNo', 100)->nullable()->comment('第三方订单号-业务单号');
            $table->decimal('money', 10)->default(0)->comment('配送费');
            $table->decimal('orderMoney', 10)->default(0)->comment('用户支付配送费');
            $table->text('rider')->nullable()->comment('骑手信息');
            $table->integer('appointment')->default(0)->comment('0 即时单1预约单');
            $table->string('stateFormat', 50)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->integer('deleted_at');
            $table->integer('callNum')->default(0)->comment('重试次数');
            $table->integer('loseType')->default(0)->comment('1 手动呼叫 2自动呼叫 3 退款');
            $table->integer('loseNum')->comment('最大重试次数');
            $table->text('log')->nullable()->comment('记录');
            $table->integer('callState')->default(0);
            $table->text('deliveryData')->nullable();
            $table->text('startAddress')->nullable();
            $table->text('endAddress')->nullable();
            $table->text('config');
            $table->integer('deliveryIndex')->default(0)->comment('当前呼叫的渠道');
            $table->timestamp('expiredTime')->nullable();
            $table->string('deliveryState', 50)->nullable();
            $table->decimal('penalMoney', 10)->default(0)->comment('违约金');
            $table->string('channelName', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('delivery_order');
    }
};
