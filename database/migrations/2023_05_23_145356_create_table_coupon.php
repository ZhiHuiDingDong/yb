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
        Schema::create('coupon', function (Blueprint $table) {
            $table->comment('优惠券表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->integer('type')->default(0)->comment("券类型：1代金券2折扣券3兑换券4配送券");
            $table->integer('couponType')->default(0)->comment("优惠类型：1商品2配送费");
            $table->integer('channel')->default(1)->comment('发放渠道1用户领取 2系统发放');
            $table->string('name')->comment('优惠券名称');
            $table->string('notes')->nullable()->comment('备注');
            $table->integer('state')->default(0)->comment('活动状态');
            $table->integer('sort')->default(0)->comment('排序');
            $table->string('scenario')->nullable()->comment('场景');
            $table->text('rule')->nullable()->comment('优惠金额/折扣');
            $table->integer('startSwitch')->default(0)->comment('门槛:0无门槛1有门槛');
            $table->decimal('startMoney', 10, 2)->default(0)->comment('门槛金额');
            $table->string('threshold')->default(1)->comment('活动门槛 1加料 2 包装费 3配送费');
            $table->integer('goodsType')->default(1)->comment('活动商品 1全部商品 2商品适用 3商品不适用');
            $table->text('goodsIds')->nullable()->comment('商品id');
            $table->integer('storeType')->default(1)->comment('活动门店 1全部门店 2门店适用 3门店不适用');
            $table->text('storeIds')->nullable()->comment('门店');
            $table->text('period')->nullable()->comment('有效期');
            $table->text('inventoryLimit')->nullable()->comment('库存/限额设置');
            $table->text('body')->nullable()->comment('优惠券说明');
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
        Schema::dropIfExists('table_coupon');
    }
};
