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
        Schema::create('word_coupon', function (Blueprint $table) {
            $table->comment('口令红包活动表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->string('name')->comment('优惠券名称');
            $table->string('logo')->nullable()->comment('优惠券名称');
            $table->string('word')->nullable()->comment('口令');
            $table->string('bg')->nullable()->comment('背景颜色');
            $table->integer('state')->default(0)->comment('活动状态');
            $table->integer('sort')->default(0)->comment('排序');
            $table->text('inventoryLimit')->nullable()->comment('库存/限额设置');
            $table->text('body')->nullable()->comment('优惠券说明');
            $table->text('couponGive')->nullable()->comment('优惠券');
            $table->integer('couponSwitch')->default(0)->comment('赠送优惠券开关');
            $table->integer('balanceSwitch')->default(0)->comment('余额赠送开关');
            $table->decimal('balance', 10, 2)->default(0)->comment('赠送余额');
            $table->integer('integralSwitch')->default(0)->comment('积分赠送开关');
            $table->integer('integral')->default(0)->comment('赠送积分');
            $table->timestamp('startTime');
            $table->timestamp('endTime');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('word_coupon_receive', function (Blueprint $table) {
            $table->comment('口令红包领取记录');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->integer('wordCouponId')->default(0);
            $table->integer('userId')->default(0);
            $table->decimal('balance', 10, 2);
            $table->integer('integral');
            $table->text('coupon');
            $table->text('data');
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
        Schema::dropIfExists('coupon_activity');
    }
};
