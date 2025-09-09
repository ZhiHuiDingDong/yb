<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
            if (!Schema::hasColumn('statistics_day', 'y')) {
                $table->integer('y')->default(0)->comment('年份');
            }
            if (!Schema::hasColumn('statistics_day', 'm')) {
                $table->integer('m')->default(0)->comment('月');
            }
            if (!Schema::hasColumn('statistics_day', 'd')) {
                $table->integer('d')->default(0)->comment('日');
            }
            if (!Schema::hasColumn('statistics_day', 'income')) {
                $table->decimal('income', 10, 2)->default(0)->comment('收入');
            }
        });
        DB::table('statistics_day')->update(['y' => DB::raw("DATE_FORMAT(`day`,'%Y')"), 'm' => DB::raw("DATE_FORMAT(`day`,'%m')"), 'd' => DB::raw("DATE_FORMAT(`day`,'%d')")]);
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
