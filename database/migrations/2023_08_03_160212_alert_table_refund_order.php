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
        Schema::table('refund_order', function (Blueprint $table) {
            if (!Schema::hasColumn('refund_order', 'goodsMoney')) {
                $table->decimal('goodsMoney', 10, 2)->nullable(0)->comment('退商品');
            }
            if (!Schema::hasColumn('refund_order', 'boxMoney')) {
                $table->decimal('boxMoney', 10, 2)->nullable(0)->comment('退包装费');
            }
            if (!Schema::hasColumn('refund_order', 'deliveryMoney')) {
                $table->decimal('deliveryMoney', 10, 2)->nullable(0)->comment('退配送费');
            }
            if (!Schema::hasColumn('refund_order', 'tableMoney')) {
                $table->decimal('tableMoney', 10, 2)->nullable(0)->comment('退桌位服务费');
            }
            if (!Schema::hasColumn('refund_order', 'type')) {
                $table->integer('type')->default(0)->comment('订单类型');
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
