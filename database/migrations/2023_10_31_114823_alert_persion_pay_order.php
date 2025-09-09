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
        Schema::table('persion_pay_order', function (Blueprint $table) {
            if (!Schema::hasColumn('persion_pay_order', 'couponId')) {
                $table->integer('couponId')->default(0)->comment('优惠券id');
            }
            if (!Schema::hasColumn('persion_pay_order', 'payGiftId')) {
                $table->integer('payGiftId')->default(0)->comment('支付有礼id');
            }
            if (!Schema::hasColumn('persion_pay_order', 'integral')) {
                $table->integer('integral')->default(0)->comment('赠送积分');
            }
            if (!Schema::hasColumn('persion_pay_order', 'exp')) {
                $table->integer('exp')->default(0)->comment('赠送成长值');
            }
            if (!Schema::hasColumn('persion_pay_order', 'sellMoney')) {
                $table->decimal('sellMoney',10,2)->default(0)->comment('原金额');
            }
            if (!Schema::hasColumn('persion_pay_order', 'discountMoney')) {
                $table->decimal('discountMoney',10,2)->default(0)->comment('原金额');
            }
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
