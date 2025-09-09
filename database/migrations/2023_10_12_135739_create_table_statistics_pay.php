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
        Schema::create('statistics_order', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('orderSn')->nullable()->index('index_orderSn');
            $table->string('mchId')->nullable();
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('storeId')->default(0)->comment('门店id')->index('index_storeId');
            $table->integer('type')->default(0)->comment('店铺id')->index('index_type');
            $table->integer('diningType')->default(0)->comment('门店id');
            $table->integer('scene')->default(0)->comment('门店id');
            $table->integer('score')->default(0)->comment('门店id');
            $table->integer('payType')->default(0)->comment('门店id')->index('index_payType');
            $table->integer('payChannel')->default(0)->comment('门店id');
            $table->integer('adminId')->default(0);
            $table->integer('state')->default(0);
            $table->date('day')->nullable()->index('index_day');
            $table->integer('h')->default(0)->index('index_h');
            $table->string('hFormat')->nullable();
            $table->decimal('money')->default(0);
            $table->decimal('sellMoney')->default(0);
            $table->decimal('refundMoney')->default(0);
            $table->integer('orderCount')->default(0);
            $table->integer('refundOrder')->default(0);
            $table->decimal('discountMoney')->default(0);
            $table->decimal('deliveryMoney')->default(0);
            $table->decimal('boxMoney')->default(0);
            $table->decimal('tableMoney')->default(0);
            $table->decimal('storedValueMoney')->default(0);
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
        Schema::dropIfExists('table_statistics_pay');
    }
};
