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
        Schema::table('order_bill', function (Blueprint $table) {
            if (!Schema::hasColumn('order_bill', 'payType')) {
                $table->integer('payType')->default(0)->comment('支付方式');
            }
            if (!Schema::hasColumn('order_bill', 'type')) {
                $table->integer('type')->default(0)->comment('订单类型');
            }
            if (!Schema::hasColumn('order_bill', 'serverGoodsMoney')) {
                $table->decimal('serverGoodsMoney', 10, 2)->default(0)->comment('商品抽佣');
            }
            if (!Schema::hasColumn('order_bill', 'storeGoodsMoney')) {
                $table->decimal('storeGoodsMoney', 10, 2)->default(0)->comment('门店商品所得');
            }
            if (!Schema::hasColumn('order_bill', 'serverBoxMoney')) {
                $table->decimal('serverBoxMoney', 10, 2)->default(0)->comment('包装费抽佣');
            }
            if (!Schema::hasColumn('order_bill', 'storeBoxMoney')) {
                $table->decimal('storeBoxMoney', 10, 2)->default(0)->comment('门店包装费所得');
            }
            if (!Schema::hasColumn('order_bill', 'serverDeliveryMoney')) {
                $table->decimal('serverDeliveryMoney', 10, 2)->default(0)->comment('运费抽佣');
            }
            if (!Schema::hasColumn('order_bill', 'storeDeliveryMoney')) {
                $table->decimal('storeDeliveryMoney', 10, 2)->default(0)->comment('门店运费所得');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
