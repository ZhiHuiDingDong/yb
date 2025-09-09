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
        Schema::create('coupon_pack', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->string('name')->nullable();
            $table->integer('state')->default(1);
            $table->integer('sales')->default(0);
            $table->integer('inventoryType')->default(1)->comment('库存类型');
            $table->integer('inventory')->default(0)->comment('库存');
            $table->string('label')->nullable()->comment('活动标签');
            $table->string('image')->nullable()->comment('券包主图');
            $table->decimal('price', 10, 2)->default(0)->comment('售卖价');
            $table->decimal('sellPrice', 10, 2)->default(0)->comment('划线价');
            $table->text('rule')->comment()->comment('');
            $table->timestamp('startTime')->default(0)->index('index_startTime');
            $table->timestamp('endTime')->default(0)->index('index_endTime');
            $table->text('couponGive')->comment("1 手动领取 2 自动发放");
            $table->integer('storeType')->default(1)->comment("适用门店 1 全部门店 2指定门店适用 3指定门店不适用");
            $table->text('storeIds')->comment("1 手动领取 2 自动发放");
            $table->timestamps();
        });
        Schema::create('coupon_pack_stores', function (Blueprint $table) {
            $table->comment('券包门店id');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->integer('couponPackId')->default(0);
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
        Schema::dropIfExists('coupon_pack');
    }
};
