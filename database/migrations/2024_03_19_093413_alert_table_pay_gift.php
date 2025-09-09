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
        Schema::table('pay_gift', function (Blueprint $table) {
            if (!Schema::hasColumn('pay_gift', 'storeId')) {
                $table->integer('storeId')->default(0)->index('index_storeId')->comment('独立门店id');
            }
        });
        Schema::table('pay_gift_receive', function (Blueprint $table) {
            $table->index('orderSn');
            $table->index('payGiftId');
            $table->index('userId');
            $table->index('storeId');
        });
        Schema::table('pay_gift_stores', function (Blueprint $table) {
            $table->index('uniacid');
            $table->index('payGiftId');
            $table->index('storeId');
            $table->index('type');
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
