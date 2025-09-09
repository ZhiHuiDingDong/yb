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
        Schema::create('member_signIn', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('userId')->default(2)->comment('用户id');
            $table->date('first')->nullable()->comment('首次签到时间');
            $table->date('last')->nullable()->comment('最后一次签到时间');
            $table->integer('total')->default(0)->comment('累计签到天数');
            $table->integer('continuous')->default(0)->comment('连续签到天数');
            $table->integer('max')->default(0)->comment('最高签到天数');
            $table->integer('couponCount')->default(0)->comment('累计赠送优惠券数量');
            $table->decimal('balance', 10, 2)->default(0)->comment('累计赠送优惠券数量');
            $table->integer('integral')->default(0)->comment('累计赠送积分券数量');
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
        Schema::dropIfExists('table_member_sing');
    }
};
