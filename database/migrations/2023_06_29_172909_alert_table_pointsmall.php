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
        Schema::table('points_mall', function (Blueprint $table) {
            if (!Schema::hasColumn('points_mall', 'body')) {
                $table->text('body')->nullable()->comment('详情内容');
            }
            if (!Schema::hasColumn('points_mall', 'coupon_collection')) {
                $table->text('coupon_collection')->nullable()->comment('卡券集合');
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
