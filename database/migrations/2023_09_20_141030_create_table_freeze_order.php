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
        Schema::create('freeze_order', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('storeId')->default(0)->comment('门店id')->index('index_storeId');
            $table->integer('userId')->default(0)->comment('营业员id')->index('index_userId');
            $table->longText('checkout')->comment('订单信息');
            $table->longText('goods')->comment('商品信息');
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
        Schema::dropIfExists('table_freeze_order');
    }
};
