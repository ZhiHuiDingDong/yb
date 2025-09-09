<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLuckyWheelLogTable extends Migration
{

    public function up()
    {
        Schema::create('lucky_wheel_log', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('userId'); // 用户ID
            $table->unsignedBigInteger('rewardId'); // 奖品ID
            $table->unsignedBigInteger('uniacid');
            $table->integer('count'); // 奖品数量
            $table->string('reward_name'); // 奖品名称
            $table->string('rewardPic')->nullable(); // 奖品图片路径
            $table->integer('state')->default(0)->comment(' 发放进度   0未发放 1发放中 2已发放'); // 发放进度   0未发放 1发放中 2已发放
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('lucky_wheel_log');
    }
}

