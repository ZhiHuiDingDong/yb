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
            if (!Schema::hasColumn('coupon', 'startTime')) {
                $table->timestamp('startTime')->nullable()->comment('活动开始时间');
            }
            if (!Schema::hasColumn('coupon', 'endTime')) {
                $table->timestamp('endTime')->nullable()->comment('活动结束时间');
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
