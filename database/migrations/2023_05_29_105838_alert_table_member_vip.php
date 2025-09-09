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
        Schema::table('member_vip', function (Blueprint $table) {
            if (!Schema::hasColumn('member_vip', 'couponSwitch')) {
                $table->integer('couponSwitch')->default(0)->comment('赠送优惠券开关');
            }
            if (!Schema::hasColumn('member_vip', 'couponGive')) {
                $table->text('couponGive')->comment('赠送优惠券');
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
