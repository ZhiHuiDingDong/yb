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
        Schema::create('pay_gift', function (Blueprint $table) {
            $table->comment('支付有礼');
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->string('name')->comment('活动名称');
            $table->string('logo')->comment('logo');
            $table->decimal('money', 10, 2)->default(0)->comment('门槛');
            $table->string('scenario')->comment('适用场景 1自提 2外卖 3堂食');
            $table->timestamp('startTime')->comment('等级名称')->index('index_startTime');
            $table->timestamp('endTime')->comment('等级名称')->index('index_endTime');
            $table->integer('balanceSwitch')->default(0)->comment('余额赠送开关');
            $table->decimal('balance', 10, 2)->default(0)->comment('赠送余额');
            $table->integer('integralSwitch')->default(0)->comment('积分赠送开关');
            $table->integer('integral')->default(0)->comment('赠送积分');
            $table->integer('couponSwitch')->default(0)->comment('赠送优惠券开关');
            $table->text('couponGive')->comment('优惠券');
            $table->integer('state')->default(1)->comment('状态');
            $table->integer('userType')->default(1)->comment('用户 1全部用户');
            $table->text('userIds')->comment('用户id');
            $table->integer('storeType')->default(1)->comment('用户 1全部门店 2指定门店 3指定门店不适用');
            $table->text('storeIds')->comment('门店id');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
        });
        Schema::create('pay_gift_stores', function (Blueprint $table) {
            $table->comment('支付有礼活动门店表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->integer('payGiftId')->default(0);
            $table->integer('storeId')->default(0);
            $table->integer('type')->default(1);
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
        Schema::dropIfExists('table_pay_gift');
    }
};
