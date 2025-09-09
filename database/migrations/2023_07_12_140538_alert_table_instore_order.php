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
            if (!Schema::hasColumn('inStore_order', 'addNum')) {
                $table->integer('addNum')->default(0)->comment('第几次加菜');
            }
            if (!Schema::hasColumn('inStore_order', 'payMoney')) {
                $table->decimal('payMoney',10,2)->default(0)->comment('支付金额');
            }
            if (!Schema::hasColumn('inStore_order', 'makedTime')) {
                $table->timestamp('makedTime')->nullable()->comment('制作完成时间');
            }
            if (!Schema::hasColumn('inStore_order', 'packaging')) {
                $table->integer('packaging')->default(0)->comment('0店内就餐 2打包带走');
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
