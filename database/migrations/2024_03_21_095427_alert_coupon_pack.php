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
        Schema::table('coupon_pack', function (Blueprint $table) {
            if (!Schema::hasColumn('coupon_pack', 'storeId')) {
                $table->integer('storeId')->default(0)->index('index_storeId')->comment('独立门店id');
            }
        });
        Schema::table('coupon_pack_stores', function (Blueprint $table) {
            $table->index('couponPackId');
            $table->index('storeId');
            $table->index('type');
            $table->index('uniacid');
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
