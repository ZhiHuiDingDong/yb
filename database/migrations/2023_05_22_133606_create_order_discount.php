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
        Schema::create('order_discount', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->default(0);
            $table->integer('orderId')->default(0)->comment('满减类型 1满额立减 2满额折扣')->index('index_orderid');
            $table->string('type')->comment('优惠类型');
            $table->decimal('money',10,2)->default(0)->comment('优惠金额');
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
        Schema::dropIfExists('order_discount');
    }
};
