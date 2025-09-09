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
        Schema::table('order_discount', function (Blueprint $table) {
            if (!Schema::hasColumn('order_discount', 'notes')) {
                $table->string('notes')->nullable();
            }
            if (!Schema::hasColumn('order_discount', 'reason')) {
                $table->string('reason')->nullable();
            }
            if (!Schema::hasColumn('order_discount', 'prentOrderSn')) {
                $table->string('prentOrderSn')->nullable();
            }
            if (!Schema::hasColumn('order_discount', 'discountType')) {
                $table->integer('discountType')->default(0)->comment('0 订单活动一次性立减 1系统活动 随着订单变化而变化');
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
