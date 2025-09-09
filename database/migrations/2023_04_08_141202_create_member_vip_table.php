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
        Schema::create('member_vip', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->default(0)->comment('店铺id');
            $table->integer('level')->default(1)->comment('等级');
            $table->string('name')->comment('等级名称');
            $table->integer('styleSwitch')->default(0)->comment('卡片样式 0默认 1 自定义');
            $table->string('style')->nullable()->comment('样式值');
            $table->integer('exp')->default(0)->comment('所需成长值');
            $table->integer('balanceSwitch')->default(0)->comment('余额赠送开关');
            $table->decimal('balance', 10)->default(0)->comment('赠送余额');
            $table->integer('integralSwitch')->default(0)->comment('积分赠送开关');
            $table->integer('integral')->default(0)->comment('赠送积分');
            $table->integer('discountSwitch')->default(0)->comment('折扣开关');
            $table->decimal('discount', 3, 1)->default(0)->comment('折扣');
            $table->integer('integralMultiplierSwitch')->default(0)->comment('积分倍率开关');
            $table->decimal('integralMultiplier', 10)->default(0)->comment('倍率');
            $table->integer('freeMailSwitch')->default(0)->comment('包邮开关');
            $table->decimal('freeMailLimit', 10)->comment('包邮门槛');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('member_vip');
    }
};
