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
        Schema::table('statistics_day', function (Blueprint $table) {
            if (!Schema::hasColumn('statistics_day', 'boxMoney')) {
                $table->decimal('boxMoney', 10, 2)->default(0)->comment('包装费');
            }
            if (!Schema::hasColumn('statistics_day', 'deliveryMoney')) {
                $table->decimal('deliveryMoney', 10, 2)->default(0)->comment('配送费');
            }
            if (!Schema::hasColumn('statistics_day', 'serverMoney')) {
                $table->decimal('serverMoney', 10, 2)->default(0)->comment('服务费');
            }
            if (!Schema::hasColumn('statistics_day', 'storeMoney')) {
                $table->decimal('storeMoney', 10, 2)->default(0)->comment('门店收入');
            }
            if (!Schema::hasColumn('statistics_day', 'startBalance')) {
                $table->decimal('startBalance')->default(0)->comment('开始本金');
            }
            if (!Schema::hasColumn('statistics_day', 'repurchase')) {
                $table->integer('repurchase')->default(0)->comment('复购人数');
            }
            if (!Schema::hasColumn('statistics_day', 'newPayUser')) {
                $table->integer('newPayUser')->default(0)->comment('新购人数');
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
