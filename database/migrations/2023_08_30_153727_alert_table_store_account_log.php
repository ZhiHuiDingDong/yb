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
        Schema::table('store_account_log', function (Blueprint $table) {
            if (!Schema::hasColumn('store_account_log', 'orderSn')) {
                $table->string('orderSn')->nullable()->comment('订单编号');
            }
            if (!Schema::hasColumn('store_account_log', 'orderType')) {
                $table->integer('orderType')->default(0)->comment('订单类型');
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
