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
        Schema::table('statistics_day', function (Blueprint $table) {
            if (!Schema::hasColumn('statistics_day', 'cashierOrder')) {
                $table->integer('cashierOrder')->default(0)->comment('收银台订单');
            }
            if (!Schema::hasColumn('statistics_day', 'cashierMoney')) {
                $table->decimal('cashierMoney', 10, 2)->default(0)->comment('收银台金额');
            }
            if (!Schema::hasColumn('statistics_day', 'aliPayOrder')) {
                $table->integer('aliPayOrder')->default(0)->comment('支付宝付款订单数');
            }
            if (!Schema::hasColumn('statistics_day', 'aliPayMoney')) {
                $table->decimal('aliPayMoney', 10, 2)->default(0)->comment('支付宝付款金额');
            }
            if (!Schema::hasColumn('statistics_day', 'h')) {
                $table->integer('h')->default(0)->comment('时间');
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
