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
            if (!Schema::hasColumn('statistics_day', 'storedValueCount')) {
                $table->integer('storedValueCount')->default(0)->comment('储值订单数');
            }
            if (!Schema::hasColumn('statistics_day', 'miniStoredValueCount')) {
                $table->integer('miniStoredValueCount')->default(0)->comment('小程序储值订单数');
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
