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
        Schema::create('coupon_activity', function (Blueprint $table) {
            $table->comment('优惠券活动表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->string('name')->comment('优惠券名称');
            $table->string('logo')->nullable()->comment('优惠券名称');
            $table->string('notes')->nullable()->comment('备注');
            $table->integer('state')->default(0)->comment('活动状态');
            $table->integer('sort')->default(0)->comment('排序');
            $table->text('inventoryLimit')->nullable()->comment('库存/限额设置');
            $table->text('body')->nullable()->comment('优惠券说明');
            $table->text('couponIds')->nullable()->comment('优惠券Id');
            $table->timestamp('startTime');
            $table->timestamp('endTime');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('coupon_activity_receive', function (Blueprint $table) {
            $table->comment('优惠券活动领取记录');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('activityId')->default(0)->index('index_activityId');
            $table->text('body');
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
        Schema::dropIfExists('coupon_activity');
    }
};
