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
        Schema::create('exchange_code', function (Blueprint $table) {
            $table->comment('兑换码活动');
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->string('name')->comment('活动名称');
            $table->integer('type')->default(1)->comment('1 一券一码 2通用码');
            $table->integer('num')->default(1)->comment('库存');
            $table->integer('giveType')->default(1)->comment('赠送类型 1优惠券 2余额');
            $table->text('couponGive')->comment('');
            $table->timestamp('startTime')->comment('等级名称')->index('index_startTime');
            $table->timestamp('endTime')->comment('等级名称')->index('index_endTime');
            $table->decimal('balance', 10, 2)->default(0);
            $table->integer('limitDaySwitct')->default(0)->comment('每人每日限领');
            $table->integer('limitDay')->default(0)->comment('限兑次数');
            $table->integer('limitSwitct')->default(0)->comment('每人总兑换次数');
            $table->integer('limit')->default(0)->comment('限兑次数');
            $table->text('body')->comment('');
            $table->string('sn')->nullable()->comment('活动编号');
            $table->timestamps();
        });

        Schema::create('exchange_code_receive', function (Blueprint $table) {
            $table->comment('兑换码列表');
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('userId')->default(0)->comment('用户id')->index('index_userId');
            $table->string('exchangeCodeId')->default(0)->comment('活动id')->index('index_exchangeCodeId');
            $table->integer('type')->default(1)->comment('1 一券一码 2通用码');
            $table->string('sn')->nullable()->comment('库存');
            $table->integer('state')->default(1)->comment('库存');
            $table->integer('display')->default(1)->comment('是否显示');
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
        Schema::dropIfExists('exchange_code');
    }
};
