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
        Schema::table('takeout_cart', function (Blueprint $table) {
            if (!Schema::hasColumn('takeout_cart', 'activityId')) {
                $table->integer('activityId')->default(0);
            }
        });
        Schema::table('order_goods', function (Blueprint $table) {
            if (!Schema::hasColumn('order_goods', 'activityId')) {
                $table->integer('activityId')->default(0);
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
