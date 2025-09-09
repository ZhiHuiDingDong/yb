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
        Schema::table('order_index', function (Blueprint $table) {
            if (!Schema::hasColumn('order_index', 'expiredTime')) {
                $table->timestamp('expiredTime')->nullable()->comment('过期时间');
            }
        });
        DB::table('order_index')->where('state', 6)->update(['expiredTime'=>date("Y-m-d H:i:s", time() + 3600 * 24)]);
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
