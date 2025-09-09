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
            if (!Schema::hasColumn('statistics_day', 'personPayCount')) {
                $table->integer('personPayCount')->default(0)->comment('收款订单数');
            }
            if (!Schema::hasColumn('statistics_day', 'personPayMoney')) {
                $table->decimal('personPayMoney', 10, 2)->default()->comment('收款金额');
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
