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
        Schema::table('takeout_order', function (Blueprint $table) {
            if (!Schema::hasColumn('takeout_order', 'goodsMoney')) {
                $table->decimal('goodsMoney',10,2)->default(0)->comment('商品价格');
            }
            if (!Schema::hasColumn('takeout_order', 'couponId')) {
                $table->integer('couponId')->default(0)->comment('优惠券');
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
