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
        Schema::create('persion_pay_order', function (Blueprint $table) {
            $table->integer('id', true)->comment('id');
            $table->string('orderSn')->comment('id')->index('index_orderSn');
            $table->integer('uniacid')->comment('标题')->index('index_uniacid');
            $table->integer('storeId')->comment('storeId')->index('index_storeId');
            $table->integer('userId')->comment('userId')->index('index_userId');
            $table->decimal('money', 10, 2)->comment('money');
            $table->integer('state')->comment('state')->index('index_state');
            $table->timestamp('expiredTime')->nullable()->comment('过期时间');
            $table->integer('isRefund')->comment('isRefund');
            $table->integer('score')->default(0)->comment('score');
            $table->string('remarks')->nullable()->comment('备注');
            $table->decimal('refundMoney')->default(0)->comment('refundMoney');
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
        //
    }
};
