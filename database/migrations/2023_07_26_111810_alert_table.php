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
        Schema::table('table', function (Blueprint $table) {
            if (!Schema::hasColumn('table', 'openTime')) {
                $table->timestamp('openTime')->nullable()->comment('开台时间');
            }
            if (!Schema::hasColumn('table', 'openTime')) {
                $table->integer('scan')->default(0)->comment('是否扫码');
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
