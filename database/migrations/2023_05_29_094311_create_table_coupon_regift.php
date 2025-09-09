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
        Schema::create('coupon_regift', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->default(0);
            $table->integer('couponId')->default(0)->comment('券id')->index('index_orderid');
            $table->integer('userId')->default(0)->comment('用户Id')->index('index_userId');
            $table->integer('memberCouponId')->default(0)->comment('券id')->index('index_memberCouponId');
            $table->integer('receiveMemberId')->default(0)->comment('接收人')->index('index_receiveMemberId');
            $table->integer('state')->default(0);
            $table->timestamp('expiredTime')->nullable();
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
        Schema::dropIfExists('table_coupon_regift');
    }
};
