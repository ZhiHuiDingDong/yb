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
            if (!Schema::hasColumn('statistics_day', 'inStoreOrder')) {
                $table->integer('inStoreOrder')->default(0)->comment('店内订单数');
            }
            if (!Schema::hasColumn('statistics_day', 'inStoreMoney')) {
                $table->decimal('inStoreMoney', 10, 2)->default(0)->comment('店内金额');
            }
            if (!Schema::hasColumn('statistics_day', 'storeAppOrder')) {
                $table->integer('storeAppOrder')->default(0)->comment('商户助手订单数');
            }
            if (!Schema::hasColumn('statistics_day', 'storeAppMoney')) {
                $table->decimal('storeAppMoney', 10, 2)->default(0)->comment('店内金额');
            }
            if (!Schema::hasColumn('statistics_day', 'cashOrder')) {
                $table->integer('cashOrder')->default(0)->comment('现金收款订单数');
            }
            if (!Schema::hasColumn('statistics_day', 'cashMoney')) {
                $table->decimal('cashMoney', 10, 2)->default(0)->comment('现金收款订金额');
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
