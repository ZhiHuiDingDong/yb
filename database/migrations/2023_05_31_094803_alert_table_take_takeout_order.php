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
            if (!Schema::hasColumn('takeout_order', 'payGiftId')) {
                $table->integer('payGiftId')->default(0)->comment('支付有礼活动id');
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
