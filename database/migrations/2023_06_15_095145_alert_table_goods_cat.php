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
        Schema::table('goods_cat', function (Blueprint $table) {
            if (!Schema::hasColumn('type', 'salesTimeSwitch')) {
                $table->integer('salesTimeSwitch')->default(0)->comment('时段销售开关');
            }
            if (!Schema::hasColumn('type', 'salesTimeData')) {
                $table->text('salesTimeData')->comment('时段销售data');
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
