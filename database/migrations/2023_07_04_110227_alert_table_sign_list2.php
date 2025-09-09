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
        Schema::table('sign_list', function (Blueprint $table) {
            if (!Schema::hasColumn('sign_list', 'first_day')) {
                $table->timestamp('first_day')->comment('首次签到时间');
            }
            if (!Schema::hasColumn('sign_list', 'last_day')) {
                $table->timestamp('last_day')->comment('上次签到时间');
            }
            if (!Schema::hasColumn('sign_list', 'final_day')) {
                $table->timestamp('final_day')->comment('最后一次签到时间');
            }
            if (!Schema::hasColumn('sign_list', 'accumulate_day')) {
                $table->integer('accumulate_day')->default(0)->comment('累计签到天数');
            }
            if (!Schema::hasColumn('sign_list', 'laccumulate_day')) {
                $table->integer('laccumulate_day')->default(0)->comment('最长连续签到');
            }
            if (!Schema::hasColumn('sign_list', 'reward')) {
                $table->string('reward')->default()->comment('签到奖励');
            }
            if (!Schema::hasColumn('sign_list', 'sign_type')){
                $table->integer('sign_type')->default(1)->comment('签到类型1普通签到2连续签到');
            }
            if (!Schema::hasColumn('sign_list', 'sign_date')){
                $table->date('sign_date')->comment('签到日期');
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
