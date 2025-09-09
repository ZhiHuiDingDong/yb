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
        Schema::create('coupon_pack_order', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('orderSn', 50)->nullable()->unique('orderSn');
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('storeId')->default(0)->index('index_storeId');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('diningType')->default(7);
            $table->integer('scene')->default(6);
            $table->integer('couponPackId')->default(0);
            $table->integer('score')->default(0);
            $table->text('couponGive');
            $table->decimal('money', 10)->default(0)->comment('订单应付金额');
            $table->decimal('sellMoney', 10)->default(0)->comment('原价');
            $table->decimal('refundMoney', 10)->default(0);
            $table->timestamp('completionTime')->nullable()->comment('完成时间');
            $table->integer('state')->default(6);
            $table->timestamp('payTime')->nullable()->comment('支付时间');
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
        Schema::dropIfExists('table_coupon_pack_order');
    }
};
