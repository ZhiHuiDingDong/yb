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
        Schema::create('plug', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->string('baseName')->comment('默认名称');
            $table->text('baseLogo')->comment('默认logo');
            $table->string('baseDesc')->nullable()->comment('默认描述');
            $table->string('name')->nullable()->comment('自定义名称');
            $table->string('logo')->nullable()->comment('自定义logo');
            $table->string('desc')->nullable()->comment('自定义描述');
            $table->integer('infoSwitch')->default(0)->comment('商家端应用信息开关');
            $table->integer('paySwitch')->default(0)->comment('收费开关');
            $table->integer('foreverSwitch')->default(0)->comment('永久价开关');
            $table->text('payData')->nullable()->comment('支付套餐');
            $table->integer('status')->default(0)->comment('状态开关');
            $table->integer('payType')->default(1)->comment('支付渠道');
            $table->timestamp('created_at')->useCurrent()->comment('创建时间');
            $table->timestamp('updated_at')->useCurrent()->comment('更新时间');
            $table->softDeletes()->comment('软删除');
            $table->string('appType', 50)->comment('应用类型：channel,puig,service');
            $table->string('appName', 50)->comment('应用名称');
            $table->integer('sort')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('plug');
    }
};
