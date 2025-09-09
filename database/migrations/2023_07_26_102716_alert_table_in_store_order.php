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
        Schema::table('inStore_order', function (Blueprint $table) {
            if (!Schema::hasColumn('inStore_order', 'openTime')) {
                $table->timestamp('openTime')->nullable()->comment('开台时间');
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
        Schema::table('inStore_order', function (Blueprint $table) {
            //
        });
    }
};
