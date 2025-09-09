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
        Schema::create('tradeIn', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('type')->default(1)->comment('满减类型 1会员价 2满额折扣');
            $table->string('name')->comment('活动名称');
            $table->string('sn')->nullable()->comment('活动编号');
            $table->integer('state')->default(0)->comment('活动状态');
            $table->integer('sort')->default(0)->comment('排序');
            $table->string('scenario')->nullable()->comment('场景');
            $table->longText('goodsData')->nullable()->comment('商品id');
            $table->integer('storeType')->default(1)->comment('活动门店 1全部门店 2门店适用 3门店不适用');
            $table->text('storeIds')->nullable()->comment('门店');
            $table->timestamp('startTime');
            $table->timestamp('endTime');
            $table->timestamps();
            $table->string('discountLabel')->nullable();
            $table->string('title')->nullable();
            $table->text('rule')->nullable();
            $table->text('discountRule')->nullable();
            $table->integer('userType')->default(1);
            $table->text('userIds')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('goods_activity');
    }
};
