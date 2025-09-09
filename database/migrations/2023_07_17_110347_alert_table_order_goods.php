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
        Schema::table('order_goods', function (Blueprint $table) {
            if (!Schema::hasColumn('order_goods', 'prentOrderSn')) {
                $table->string('prentOrderSn')->nullable()->comment('用户Id');
            }
            if (!Schema::hasColumn('order_goods', 'refundMoney')) {
                $table->decimal('refundMoney',10,2)->default(0)->comment('用户Id');
            }
            if (!Schema::hasColumn('order_goods', 'addSort')) {
                $table->integer('addSort')->default(0)->comment('用户Id');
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
