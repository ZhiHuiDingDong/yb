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
        Schema::create('member_gift_big', function (Blueprint $table) {
            $table->comment('新人礼包');
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->string('name')->comment('等级名称');
            $table->timestamp('startTime')->comment('等级名称')->index('index_startTime');
            $table->timestamp('endTime')->comment('等级名称')->index('index_endTime');
            $table->integer('balanceSwitch')->default(0)->comment('余额赠送开关');
            $table->decimal('balance', 10,2)->default(0)->comment('赠送余额');
            $table->integer('integralSwitch')->default(0)->comment('积分赠送开关');
            $table->integer('integral')->default(0)->comment('赠送积分');
            $table->integer('couponSwitch')->default(0)->comment('赠送优惠券开关');
            $table->text('couponGive')->comment('优惠券');
            $table->integer('state')->default(1)->comment('状态');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
        });
        Schema::create('member_gift_big_receive', function (Blueprint $table) {
            $table->comment('');
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('bigId')->default(0)->comment('礼包id')->index('index_bigId');
            $table->integer('userId')->default(0)->comment('用户id')->index('index_userId');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('member_gift_big');
    }
};
