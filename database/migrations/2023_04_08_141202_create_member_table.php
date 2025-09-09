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
        Schema::create('member', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->string('nickname', 20)->default('')->comment('用户名');
            $table->string('mobile', 20)->default('')->comment('手机号');
            $table->string('password')->default('')->comment('密码');
            $table->integer('state')->default(1)->comment('状态');
            $table->timestamps();
            $table->integer('uniacid')->default(0);
            $table->string('avatar')->nullable();
            $table->integer('score')->default(1);
            $table->string('labelId')->nullable();
            $table->softDeletes();
            $table->string('notes', 50)->nullable();
            $table->integer('sex')->nullable();
            $table->string('realname', 50)->nullable();
            $table->date('birthday')->nullable();
            $table->integer('groupId')->default(0);
            $table->integer('vipId')->default(0);
            $table->string('vipCard', 20)->nullable()->unique('indexVipCard')->comment('会员卡号');
            $table->timestamp('vipCreateTime')->nullable();
            $table->text('region')->nullable();
            $table->integer('registerStore')->default(0);
            $table->integer('isPay')->default(0)->comment('今天是否购买 每日凌晨初始化');
            $table->timestamp('payTime')->nullable();
            $table->integer('payStoreId')->default(0)->comment('首次消费门店');
            $table->date('lastLogin')->nullable();

            $table->index(['uniacid', 'mobile', 'created_at'], 'index_uniacid');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('member');
    }
};
