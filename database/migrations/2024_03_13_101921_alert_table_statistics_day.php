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
            $table->index('uniacid');
            $table->index('storeId');
            $table->index('day');
        });
        
        Schema::table('order_goods', function (Blueprint $table) {
            $table->index('uniacid');
            $table->index('storeId');
            $table->index('prentOrderSn');
            $table->index('specMd5');
            $table->index('spuId');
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
