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
        Schema::table('coupon', function (Blueprint $table) {
            if (!Schema::hasColumn('coupon', 'sn')) {
                $table->string('sn')->nullable()->comment('券码');
            }
        });
        Schema::table('member_coupon', function (Blueprint $table) {
            if (!Schema::hasColumn('member_coupon', 'sn')) {
                $table->string('sn')->nullable()->comment('用户券码');
            }
            if (!Schema::hasColumn('member_coupon', 'activityId')) {
                $table->integer('activityId')->default(0)->comment('活动id');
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
