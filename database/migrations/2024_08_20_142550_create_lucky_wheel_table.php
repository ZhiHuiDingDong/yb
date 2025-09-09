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
        Schema::create('lucky_wheel', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('uniacid')->unsigned();
            $table->tinyInteger('state')->nullable();
            $table->smallInteger('acquireType')->nullable()->comment("
                <el-option label=\"下单赠送抽奖次数\" :value=\"0\" />
                <el-option label=\"仅第一次下单赠送抽奖次数\" :value=\"1\" />
                <el-option label=\"每天赠送抽奖次数\" :value=\"2\" />
                <el-option label=\"每周赠送抽奖次数\" :value=\"3\" />
                <el-option label=\"每月赠送抽奖次数\" :value=\"4\" />
            ");
            $table->integer('count')->nullable();
            $table->tinyInteger('storeType')->nullable();
            $table->text('storeIds')->nullable();
            $table->string('popPic')->nullable();
            $table->text('acquireMethods')->nullable();
            $table->decimal('threshold', 10, 2);
            $table->text('desc')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lucky_wheel');
    }
};
