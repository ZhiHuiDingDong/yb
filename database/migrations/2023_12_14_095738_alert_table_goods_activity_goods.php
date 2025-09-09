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
        Schema::table('goods_activity_goods', function (Blueprint $table) {
            if (!Schema::hasColumn('goods_activity_goods', 'userType')) {
                $table->integer('userType')->default(1);
            }
        });
        Schema::table('goods_activity', function (Blueprint $table) {
            if (!Schema::hasColumn('goods_activity', 'userType')) {
                $table->integer('userType')->default(1);
            }
            if (!Schema::hasColumn('goods_activity', 'userIds')) {
                $table->text('userIds')->nullable();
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
