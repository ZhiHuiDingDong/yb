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
        Schema::table('order_discount', function (Blueprint $table) {
            if (!Schema::hasColumn('order_discount', 'activityName')) {
                $table->string('activityName')->nullable(0)->comment('活动名称');
            }
            if (!Schema::hasColumn('order_discount', 'activityId')) {
                $table->integer('activityId')->default(0)->comment('活动id');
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
