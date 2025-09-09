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
        Schema::table('order_goods', function (Blueprint $table) {
            if (!Schema::hasColumn('order_goods', 'state')) {
                $table->integer('state')->default(0)->comment('渠道ids');
            }
            if (!Schema::hasColumn('order_goods', 'type')) {
                $table->integer('type')->default(0)->comment('订单类型');
            }
            if (!Schema::hasColumn('order_goods', 'refundMoney')) {
                $table->decimal('refundMoney', 10, 2)->default(0)->comment('退款金额');
            }
            if (!Schema::hasColumn('order_goods', 'prentOrderSn')) {
                $table->string('prentOrderSn')->nullable()->comment('主订单订单号')->index('index_prentOrderSn');
            }
            if (!Schema::hasColumn('order_goods', 'addSort')) {
                $table->integer('addSort')->default(0)->comment('第几次加菜');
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
