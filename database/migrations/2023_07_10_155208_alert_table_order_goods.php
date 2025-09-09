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
            if (!Schema::hasColumn('order_goods', 'diningType')) {
                $table->integer('diningType')->default(0)->comment('订单类型1桌台点餐2送餐到卓3排队叫号');
            }
            if (!Schema::hasColumn('order_goods', 'scene')) {
                $table->integer('scene')->default(0)->comment('订单类型1桌台点餐2送餐到卓3排队叫号');
            }
            if (Schema::hasColumn('order_goods', 'type')) {
                $table->dropColumn(['type']);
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
    }
};
