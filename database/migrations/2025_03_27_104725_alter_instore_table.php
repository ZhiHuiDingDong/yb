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
        Schema::table('inStore_order', function (Blueprint $table) {
            if (!Schema::hasColumn('inStore_order', 'service_charge')) {
                $table->float('service_charge',8,2)->default(0)->comment('订单服务费率');
            }
            if (!Schema::hasColumn('inStore_order', 'service_money')) {
                $table->float('service_money',10,2)->default(0)->comment('订单服务费');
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
