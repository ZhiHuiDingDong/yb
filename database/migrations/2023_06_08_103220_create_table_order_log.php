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
        Schema::create('order_log', function (Blueprint $table) {
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->string('orderSn')->nullable()->comment('订单编号')->index('index_orderSn');
            $table->integer('state')->default(0)->comment('类型');
            $table->string('log')->nullable()->comment('记录');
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
        Schema::dropIfExists('table_order_log');
    }
};
