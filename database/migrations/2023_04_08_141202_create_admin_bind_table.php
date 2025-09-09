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
        Schema::create('admin_bind', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('userId')->default(0)->comment('用户Id');
            $table->string('type', 50)->default('')->comment('类型:lite/wechat/ali/toutiao');
            $table->string('unionid', 100)->nullable()->comment('unionid');
            $table->string('openid', 100)->default('')->comment('openid');
            $table->string('channel', 50)->comment('频道');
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
        Schema::dropIfExists('admin_bind');
    }
};
