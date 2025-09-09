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
        Schema::dropIfExists('order_pay');
        Schema::create('order_pay', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->string('orderSn')->nullable()->index('index_orderSn');
            $table->string('prentOrderSn')->nullable()->index('index_prentOrderSn');
            $table->string('thirdNo')->nullable();
            $table->integer('payType')->default(0);
            $table->integer('payTempId')->default(0);
            $table->integer('profit_sharing')->default(0);
            $table->integer('payChannel')->default(0);
            $table->decimal('money', 10, 2)->nullable();
            $table->integer('state')->default(0);
            $table->decimal('refundMoney', 10, 2)->default(0);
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
        Schema::dropIfExists('order_pay');
    }
};
