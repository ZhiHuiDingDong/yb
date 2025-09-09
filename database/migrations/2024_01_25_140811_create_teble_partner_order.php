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
        Schema::create('partner_order', function (Blueprint $table) {
            $table->id();
            $table->string('orderSn', 50)->nullable()->index('index_orderSn');
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('storeId')->default(0)->index('index_storeId');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('partnerId')->default(0)->index('index_partnerId');
            $table->decimal('orderMoney', 10, 2)->default(0);
            $table->decimal('money', 10, 2)->default(0);
            $table->integer('state')->default(0)->index('index_state');
            $table->integer('level')->default(0);
            $table->integer('isPay')->default(0);
            $table->integer('isRefund')->default(0);
            $table->integer('isBill')->default(0);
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
        Schema::dropIfExists('teble_partner_order');
    }
};
