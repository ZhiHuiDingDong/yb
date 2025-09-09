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
        Schema::create('register_mini', function (Blueprint $table) {
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->comment('标题')->index('index_uniacid');
            $table->string('name')->nullable()->comment('企业名');
            $table->string('code')->nullable()->comment('企业代码');
            $table->string('code_type')->nullable()->comment('企业代码类型 1：统一社会信用代码（18 位） 2：组织机构代码（9 位 xxxxxxxx-x） 3：营业执照注册号(15 位)');
            $table->string('legal_persona_wechat')->nullable()->comment('法人微信号');
            $table->string('legal_persona_name')->nullable()->comment('法人姓名（绑定银行卡）');
            $table->string('component_phone')->nullable()->comment('第三方联系电话');
            $table->integer('state')->comment('申请状态 0 待审核 1 成功 2 失败');
            $table->integer('status')->comment('状态');
            $table->string('msg')->nullable()->comment('创建小程序appid');
            $table->string('auth_code')->nullable()->comment('第三方授权码');
            $table->string('appid')->nullable()->comment('创建小程序appid');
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
        //
    }
};
