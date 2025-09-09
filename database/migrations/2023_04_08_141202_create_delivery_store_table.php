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
        Schema::create('delivery_store', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->string('name', 50)->comment('名称');
            $table->string('desc')->nullable()->comment('简介');
            $table->text('channel')->nullable()->comment('配送渠道 1麦芽田2马科');
            $table->integer('deliveryType')->comment('配送方1商家 2门店自定义');
            $table->text('deliveryData')->comment('自定义配送数据');
            $table->integer('receivingMinutes')->default(0)->comment('订单接单后分钟开始呼叫');
            $table->integer('advanceOrderMinutes')->default(0)->comment('预订单订单接单后分钟开始呼叫');
            $table->integer('advanceOrderType')->default(1)->comment('预订单类型 1接单后 2 预约时间前');
            $table->integer('loseType')->default(1)->comment('呼叫失败后处理 1手动呼叫2重试 3退款');
            $table->integer('loseNum')->default(1)->comment('重试次数');
            $table->integer('kmMinutes')->default(0)->comment('3千米内配送时间');
            $table->integer('kmPushMinutes')->comment('3千米外每千米配送分钟');
            $table->integer('km')->default(0)->comment('配送半径Km');
            $table->integer('priceType')->default(1)->comment('1固定2距离3区域');
            $table->text('priceFixData')->nullable()->comment('固定价格参数');
            $table->text('priceDistanceData')->nullable()->comment('按距离配送参数');
            $table->text('priceAreaData')->nullable()->comment('按区域配送参数');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
            $table->text('startRule')->nullable()->comment('起送条件');
            $table->integer('estimate')->default(0)->comment('预计送达');
            $table->integer('storeId')->default(0);
            $table->integer('callType')->default(0)->comment('0自定义1最快2最省');
            $table->integer('ruleId')->default(0);
            $table->integer('makeMinutes')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('delivery_store');
    }
};
