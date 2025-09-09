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
        Schema::create('window_coupon', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->string('name')->nullable();
            $table->integer('state')->default(1);
            $table->timestamp('startTime')->default(0)->index('index_startTime');
            $table->timestamp('endTime')->default(0)->index('index_endTime');
            $table->integer('pos')->default(0)->index('index_pos');
            $table->integer('receiveType')->default(1)->comment("1 手动领取 2 自动发放");
            $table->text('couponGive')->comment("1 手动领取 2 自动发放");
            $table->integer('storeType')->default(1)->comment("适用门店 1 全部门店 2指定门店适用 3指定门店不适用");
            $table->text('storeIds')->comment("1 手动领取 2 自动发放");
            $table->timestamps();
        });
        Schema::create('window_coupon_receive', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('windowCouponId')->default(0)->index('index_windowCouponId');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->timestamps();
        });
        Schema::create('window_coupon_stores', function (Blueprint $table) {
            $table->comment('弹窗活动门店表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->integer('windowCouponId')->default(0);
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
        //
    }
};
