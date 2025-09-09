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
            if (!Schema::hasColumn('persion_pay_order', 'payTime')) {
                $table->timestamp('payTime')->nullable()->comment('订单支付时间');
            }
        });
        Schema::table('storeValue_order', function (Blueprint $table) {
            if (!Schema::hasColumn('storeValue_order', 'payTime')) {
                $table->timestamp('payTime')->nullable()->comment('订单支付时间');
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
