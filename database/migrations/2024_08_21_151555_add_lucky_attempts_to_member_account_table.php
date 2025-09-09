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
        Schema::table('member_account', function (Blueprint $table) {
            $table->integer('luckyAttempts')->default(0)->comment('抽奖次数');
            $table->timestamp('lastLuckyTime')->nullable()->comment('上次获取抽奖次数时间');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('member_account', function (Blueprint $table) {
            $table->dropColumn('luckyAttempts');
            $table->dropColumn('lastLuckyTime');

        });
    }
};
