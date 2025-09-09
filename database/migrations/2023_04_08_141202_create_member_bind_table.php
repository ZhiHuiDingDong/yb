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
        Schema::create('member_bind', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('userId')->default(0)->index('userIndex')->comment('用户Id');
            $table->string('type', 50)->default('')->comment('类型:lite/wechat/ali/toutiao');
            $table->string('unionid', 100)->nullable()->index('unionid')->comment('unionid');
            $table->string('openid', 100)->default('')->index('openid')->comment('openid');
            $table->string('nickname', 100)->default('')->comment('昵称');
            $table->string('avatar')->nullable()->comment('头像');
            $table->string('mobile', 20)->default('')->index('mobile')->comment('手机');
            $table->text('data')->comment('数据');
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
        Schema::dropIfExists('member_bind');
    }
};
