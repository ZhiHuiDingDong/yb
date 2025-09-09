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
        Schema::table('coupon_pack_order', function (Blueprint $table) {
            if (!Schema::hasColumn('coupon_pack_order', 'afterSaleCompletion')) {
                $table->string('afterSaleCompletion')->nullable()->comment('退款完成时间');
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
