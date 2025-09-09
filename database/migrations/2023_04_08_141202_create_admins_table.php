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
        Schema::create('admins', function (Blueprint $table) {
            $table->comment('');
            $table->increments('id');
            $table->string('username', 50)->default('')->unique('username')->comment('用户名');
            $table->string('mobile', 15)->default('')->unique('mobile')->comment('手机号');
            $table->string('password', 200)->default('')->comment('密码');
            $table->string('nickname', 50)->default('')->comment('昵称');
            $table->string('avatar')->default('')->comment('头像');
            $table->string('ip', 45)->default('0.0.0.0')->comment('登陆IP');
            $table->integer('role_id')->default(1)->comment('权限等级');
            $table->integer('type')->default(2)->comment('用户类型0总管理员1平台管理员2管理员3区域代理4区域管理员');
            $table->integer('uniacid')->default(0)->comment('平台id:0总后台管理员');
            $table->timestamp('login_time')->nullable()->default('2022-05-16 14:13:05')->comment('登陆时间');
            $table->timestamp('last_login_time')->nullable()->default('2022-05-16 14:13:05')->comment('最后一次登陆');
            $table->timestamps();
            $table->softDeletes();
            $table->integer('createStoreNum')->nullable()->comment('可创建门店数量');
            $table->integer('status')->default(1)->comment('状态1启用2禁用');
            $table->string('data')->nullable()->comment('存储的套餐数据集合');
            $table->integer('isAdmin')->nullable()->comment('是否是业务主管理员');
            $table->integer('group_id')->nullable()->default(0)->comment('用户分组id');
            $table->integer('channel')->comment('来源1:后台添加,2:注册');
            $table->string('superPassword')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admins');
    }
};
