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
        Schema::table('window_coupon', function (Blueprint $table) {
            if (!Schema::hasColumn('window_coupon', 'storeId')) {
                $table->integer('storeId')->default(0)->index('index_storeId')->comment('独立门店id');
            }
        });
        Schema::table('window_coupon_stores', function (Blueprint $table) {
            $table->index('uniacid');
            $table->index('type');
            $table->index('storeId');
            $table->index('windowCouponId');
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
