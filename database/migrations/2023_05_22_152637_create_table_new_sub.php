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
        Schema::create('newSub', function (Blueprint $table) {
            $table->comment('新客立减活动表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->string('name')->comment('活动名称');
            $table->integer('state')->default(0)->comment('活动状态');
            $table->integer('sort')->default(0)->comment('排序');
            $table->string('scenario')->nullable()->comment('场景');
            $table->decimal('money', 10, 2)->nullable()->comment('活动规则');
            $table->integer('goodsType')->default(1)->comment('活动商品 1全部商品 2商品适用 3商品不适用');
            $table->text('goodsIds')->nullable()->comment('商品id');
            $table->integer('storeType')->default(1)->comment('活动门店 1全部门店 2门店适用 3门店不适用');
            $table->text('storeIds')->nullable()->comment('门店');
            $table->timestamp('startTime');
            $table->timestamp('endTime');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('newSub_goods', function (Blueprint $table) {
            $table->comment('满减活动商品表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->integer('newSubId')->default(0);
            $table->integer('spuId')->default(0);
            $table->integer('type')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('newSub_stores', function (Blueprint $table) {
            $table->comment('满减活动门店表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->integer('newSubId')->default(0);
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
        Schema::dropIfExists('table_new_sub');
    }
};
