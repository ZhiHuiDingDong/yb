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
        Schema::table('take_screen', function (Blueprint $table) {
            if (!Schema::hasColumn('take_screen', 'diningType')) {
                $table->integer('diningType')->default(0)->comment('订单类型');
            }
            if (!Schema::hasColumn('take_screen', 'source')) {
                $table->integer('source')->default(0)->comment('订单来源');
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
