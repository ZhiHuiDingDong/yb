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
        Schema::table('pay_gift_receive', function (Blueprint $table) {
            if (!Schema::hasColumn('pay_gift_receive', 'orderId')) {
                $table->integer('orderId')->default(0);
            }
            if (!Schema::hasColumn('pay_gift_receive', 'integral')) {
                $table->integer('integral')->default(0);
            }
            if (!Schema::hasColumn('pay_gift_receive', 'balance')) {
                $table->integer('balance')->default(0);
            }
            if (!Schema::hasColumn('pay_gift_receive', 'couponGive')) {
                $table->text('couponGive');
            }
            if (!Schema::hasColumn('pay_gift_receive', 'userId')) {
                $table->integer('userId')->default(0);
            }
            if (!Schema::hasColumn('pay_gift_receive', 'storeId')) {
                $table->integer('storeId')->default(0);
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
