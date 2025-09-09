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
        Schema::table('points_mall_order', function (Blueprint $table) {
            if (!Schema::hasColumn('points_mall_order', 'deliveryMoney')) {
                $table->decimal('deliveryMoney', 10, 2)->default(0)->comment('配送费');
            }
            if (!Schema::hasColumn('points_mall_order', 'changeBeforState')) {
                $table->integer('changeBeforState')->default(0)->comment('配送费');
            }
            if (!Schema::hasColumn('points_mall_order', 'expiredTime')) {
                $table->timestamp('expiredTime')->nullable()->comment('过期时间');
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
