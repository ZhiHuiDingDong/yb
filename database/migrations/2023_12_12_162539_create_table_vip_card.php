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
        // Schema::create('coupon_pack_order', function (Blueprint $table) {
        //     $table->integer('id', true);
        //     $table->string('orderSn', 50)->nullable()->unique('orderSn');
        //     $table->integer('uniacid')->default(0)->index('index_uniacid');
        //     $table->integer('storeId')->default(0)->index('index_storeId');
        //     $table->integer('userId')->default(0)->index('index_userId');
        //     $table->text('couponGive');
        //     $table->integer('state')->default(1);
        //     $table->string('name')->nullable()->comment('权益卡名称');
        //     $table->string('desc')->nullable()->comment('权益卡描述');
        //     $table->integer('imageType')->default(0)->comment('权益卡图片类型');
        //     $table->string('image')->nullable()->comment('权益卡图片');
        //     $table->integer('textColor')->default(1)->comment('文字颜色1白2黑');
        //     $table->string('themeColor')->nullable()->comment('主题颜色');
        //     $table->decimal('money',10,2)->default(0)->comment('售价');
        //     $table->integer('day')->default(0)->comment('天数');
        //     $table->integer('dayType')->default(0)->comment('生效时间');
        //     $table->time('dayStart')->default('00:00:00');
        //     $table->time('dayEnd')->default('23:59:59');
        //     $table->timestamp('startTime')->nullable();
        //     $table->timestamp('endTime')->nullable();
        //     $table->integer('buyType')->default(1)->comment('开卡/续卡规则:1权益卡仅可购买一次，过期后不可再次购买2权益卡到期后可重新购买，过期前不支持续费');
        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_vip_card');
    }
};
