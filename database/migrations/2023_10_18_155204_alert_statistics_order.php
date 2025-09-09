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
        Schema::table('statistics_order', function (Blueprint $table) {
            if (!Schema::hasColumn('statistics_order', 'payTime')) {
                $table->timestamp('payTime')->nullable()->comment('订单支付时间');
            }
            if (!Schema::hasColumn('statistics_order', 'thirdNo')) {
                $table->string('thirdNo')->nullable()->comment('第三方订单号');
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
