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
        Schema::table('points_mall', function (Blueprint $table) {
            if (!Schema::hasColumn('points_mall', 'balance')) {
                $table->decimal('balance',10,2)->default(0)->comment('签到时间线');
            }
            if (!Schema::hasColumn('points_mall', 'deliveryChannel')) {
                $table->string('deliveryChannel')->nullable()->comment('配送渠道1快递发货2自提');
            }
            if (!Schema::hasColumn('points_mall', 'storeType')) {
                $table->integer('storeType')->default(1)->comment();
            }
            if (!Schema::hasColumn('points_mall', 'storeIds')) {
                $table->text('storeIds')->nullable()->comment();
            }
            if (Schema::hasColumn('points_mall', 'original_price')) {
                $table->decimal('original_price', 10, 2)->default(0)->change();
            }
            if (Schema::hasColumn('points_mall', 'stock')) {
                $table->integer('stock')->default(0)->change();
            }
            if (Schema::hasColumn('points_mall', 'sales')) {
                $table->integer('sales')->default(0)->change();
            }
            if (Schema::hasColumn('points_mall', 'integral')) {
                $table->integer('integral')->default(0)->change();
            }
            if (Schema::hasColumn('points_mall', 'money')) {
                $table->decimal('money', 10, 2)->default(0)->change();
            }
            if (Schema::hasColumn('points_mall', 'limit_type')) {
                $table->integer('limit_type')->default(0)->change();
            }
            if (Schema::hasColumn('points_mall', 'limit_num')) {
                $table->integer('limit_num')->default(0)->change();
            }
            if (Schema::hasColumn('points_mall', 'delivery_switch')) {
                $table->integer('delivery_switch')->default(0)->change();
            }
            if (Schema::hasColumn('points_mall', 'delivery_fee')) {
                $table->decimal('delivery_fee', 10, 2)->default(0)->change();
            }
            if (Schema::hasColumn('points_mall', 'delivery_fee')) {
                $table->decimal('delivery_fee', 10, 2)->default(0)->change();
            }
            if (!Schema::hasColumn('points_mall', 'state')) {
                $table->integer('state')->default(1);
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
