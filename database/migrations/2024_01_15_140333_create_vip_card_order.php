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
        Schema::create('equity_card_order', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('orderSn', 50)->nullable()->unique('orderSn');
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('storeId')->default(0)->index('index_storeId');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->timestamp('startTime')->comment("开卡时间");
            $table->timestamp('endTime')->comment("结束时间");
            $table->integer('state')->default(1)->index('index_state');
            $table->integer('equityCardId')->default(0);
            $table->integer('score')->default(0);
            $table->decimal('money', 10, 2)->default(0);
            $table->decimal('sellMoney', 10, 2)->default(0);
            $table->timestamp('refundMoney')->nullable();
            $table->timestamp('completionTime')->nullable();
            $table->timestamp('payTime')->nullable();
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
        Schema::dropIfExists('vip_card_order');
    }
};
