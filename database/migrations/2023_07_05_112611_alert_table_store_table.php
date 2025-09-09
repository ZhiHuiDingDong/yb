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
        Schema::table('table', function (Blueprint $table) {
            if (!Schema::hasColumn('table', 'state')) {
                $table->integer('state')->default(0)->comment('状态  0空位 1待下单 2待结算 3已预结算');
            }
            if (!Schema::hasColumn('table', 'people')) {
                $table->integer('people')->default(0)->comment('就餐人数');
            }
            if (!Schema::hasColumn('table', 'orderSn')) {
                $table->string('orderSn')->nullable()->comment('订单编号');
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
