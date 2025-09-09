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
        Schema::table('window_coupon_receive', function (Blueprint $table) {
            if (!Schema::hasColumn('window_coupon_receive', 'balance')) {
                $table->decimal('balance',10,2)->default(0)->comment('赠送余额');
            }
            if (!Schema::hasColumn('window_coupon_receive', 'integral')) {
                $table->integer('integral')->default(0)->comment('赠送积分');
            }
            if (!Schema::hasColumn('window_coupon_receive', 'coupon')) {
                $table->text('coupon')->nullable()->comment('赠送优惠券');
            }
            if (!Schema::hasColumn('window_coupon_receive', 'data')) {
                $table->text('data')->comment('活动json');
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

    }
};
