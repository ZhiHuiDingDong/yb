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
        Schema::create('member_coupon', function (Blueprint $table) {
            $table->comment('用户优惠券表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('orderId')->default(0)->index('index_orderId');
            $table->integer('couponId')->default(0)->index('index_couponId');
            $table->integer('channel')->default(1)->comment('发放渠道1用户领取 2弹窗发放 3新人专享 4 批量发放 5 新人礼包 6 消费有礼 7 集点有礼 8优惠券包 9日历签到 10');
            $table->integer('state')->default(0)->comment('状态:0已过期 1未适用2已使用');
            $table->integer('sort')->default(0)->comment('排序');
            $table->timestamp('startTime');
            $table->timestamp('endTime');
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
        Schema::dropIfExists('table_member_coupon');
    }
};
