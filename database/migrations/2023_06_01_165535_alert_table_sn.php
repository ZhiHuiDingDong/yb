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
        Schema::table('fullsub', function (Blueprint $table) {
            if (!Schema::hasColumn('fullsub', 'sn')) {
                $table->string('sn')->nullable()->comment('活动编号');
            }
        });
        Schema::table('newSub', function (Blueprint $table) {
            if (!Schema::hasColumn('newSub', 'sn')) {
                $table->string('sn')->nullable()->comment('活动编号');
            }
        });
        Schema::table('member_gift_big', function (Blueprint $table) {
            if (!Schema::hasColumn('member_gift_big', 'sn')) {
                $table->string('sn')->nullable()->comment('活动编号');
            }
        });
        Schema::table('pay_gift', function (Blueprint $table) {
            if (!Schema::hasColumn('pay_gift', 'sn')) {
                $table->string('sn')->nullable()->comment('活动编号');
            }
        });
        Schema::table('order_collect', function (Blueprint $table) {
            if (!Schema::hasColumn('order_collect', 'sn')) {
                $table->string('sn')->nullable()->comment('活动编号');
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
