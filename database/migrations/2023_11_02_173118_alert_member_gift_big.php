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
        Schema::table('member_gift_big', function (Blueprint $table) {
            if (!Schema::hasColumn('member_gift_big', 'images')) {
                $table->string('images')->nullable()->comment('详情图');
            }
        });
        Schema::table('window_coupon', function (Blueprint $table) {
            if (!Schema::hasColumn('window_coupon', 'images')) {
                $table->string('images')->nullable()->comment('详情图');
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
