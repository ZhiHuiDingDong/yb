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
        Schema::create('fullsub', function (Blueprint $table) {
            $table->comment('满减活动表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->integer('type')->default(1)->comment('满减类型 1满额立减 2满额折扣');
            $table->string('name')->comment('活动名称');
            $table->integer('state')->default(0)->comment('活动状态');
            $table->integer('sort')->default(0)->comment('排序');
            $table->string('scenario')->nullable()->comment('场景');
            $table->integer('userType')->default(1)->comment('活动对象');
            $table->text('rules')->nullable()->comment('活动规则');
            $table->string('threshold')->default(1)->comment('活动门槛 1加料 2 包装费 3配送费');
            $table->integer('goodsType')->default(1)->comment('活动商品 1全部商品 2商品适用 3商品不适用');
            $table->text('goodsIds')->nullable()->comment('商品id');
            $table->integer('storeType')->default(1)->comment('活动门店 1全部门店 2门店适用 3门店不适用');
            $table->text('storeIds')->nullable()->comment('门店');
            $table->timestamp('startTime');
            $table->timestamp('endTime');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('fullsub_goods', function (Blueprint $table) {
            $table->comment('满减活动商品表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->integer('fullsubId')->default(0);
            $table->integer('spuId')->default(0);
            $table->integer('type')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('fullsub_stores', function (Blueprint $table) {
            $table->comment('满减活动门店表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->integer('fullsubId')->default(0);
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
        Schema::dropIfExists('table_fullsub');
    }
};
