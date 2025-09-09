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
        Schema::create('equity_card', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('storeId')->default(0)->index('index_storeId');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('state')->default(1);
            $table->string('name')->nullable()->comment('权益卡名称');
            $table->string('desc')->nullable()->comment('权益卡描述');
            $table->integer('imageType')->default(0)->comment('权益卡图片类型');
            $table->string('image')->nullable()->comment('权益卡图片');
            $table->integer('textColor')->default(1)->comment('文字颜色1白2黑');
            $table->string('themeColor')->nullable()->comment('主题颜色');
            $table->decimal('money', 10, 2)->default(0)->comment('售价');
            $table->integer('day')->default(0)->comment('天数');
            $table->integer('dayType')->default(0)->comment('生效时间');
            $table->time('dayStart')->default('00:00:00');
            $table->time('dayEnd')->default('23:59:59');
            $table->timestamp('startTime')->nullable();
            $table->timestamp('endTime')->nullable();
            $table->integer('storeType')->default(0)->comment('门店适用');
            $table->text('storeIds')->comment('门店ids');
            $table->integer('buyType')->default(1)->comment('开卡/续卡规则:1权益卡仅可购买一次，过期后不可再次购买2权益卡到期后可重新购买，过期前不支持续费');
            $table->integer('discountSwitch')->default(0)->comment('商品折扣开关');
            $table->string('discountTitle')->nullable()->comment('名称');
            $table->string('discountDesc')->nullable()->comment('描述');
            $table->integer('discountShow')->default(0)->comment('展示折扣商品开关');
            $table->integer('goodsType')->default(0)->comment('适用商品');
            $table->longText('goods')->comment('适用商品');
            $table->integer('discountType')->default(0)->comment('规则');
            $table->text('discountRule')->comment('规则');
            $table->integer('couponSwitch')->default(0)->comment('赠送优惠券开关');
            $table->longText('couponGive')->comment('赠送优惠券开关');
            $table->text('periodCouponGive')->comment('周期赠送优惠券');
            $table->integer('deliveryFreeSwitch')->default(0)->comment('赠送优惠券开关');
            $table->string('deliveryFreeTitle')->nullable()->comment('名称');
            $table->string('deliveryFreeDesc')->nullable()->comment('描述');
            $table->decimal('deliveryFreeMoney', 10, 2)->default(0)->comment('描述');
            $table->longText('deliveryFreeGoods', 10, 2)->comment('描述');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('equity_card_member', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('orderSn', 50)->nullable()->unique('orderSn');
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('storeId')->default(0)->index('index_storeId');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('equityCardId')->default(0);
            $table->timestamp('startTime')->comment("开卡时间");
            $table->timestamp('endTime')->comment("结束时间");
            $table->timestamp('nextTime')->comment("下次发券时间");
            $table->softDeletes();
        });
        Schema::create('equity_card_goods', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('equityCardId')->default(0)->index('index_equityCardId');
            $table->integer('spuId')->default(0)->index('index_spuId');
            $table->integer('discountType')->default(0);
            $table->decimal('wmDiscount', 10, 2)->default(0);
            $table->decimal('dnDiscount', 10, 2)->default(0);
            $table->text('rule');
            $table->text('discountRule');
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
        Schema::dropIfExists('equity_card');
    }
};
