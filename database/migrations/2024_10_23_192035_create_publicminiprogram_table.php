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
        Schema::create('public_program_config', function (Blueprint $table) {
            $table->increments('id');
            $table->string('program_name')->comment('小程序名称');
            $table->string('appid')->comment('小程序appid');
            $table->string('secret_key')->comment('微信小程序secret_key');
            $table->integer('type')->default(1)->comment('小程序类型 1：微信 2：支付宝	');
            $table->string('public_key')->comment('	支付宝公钥');
            $table->string('private_key')->comment('支付宝应用私钥');
            $table->string('version')->nullable()->comment('小程序版本');
            $table->string('logo')->nullable()->comment('小程序图标');
            $table->integer('verify_mode')->default(1)->comment('骗审模式 1：开启 0：关闭');
            $table->string('note')->nullable()->comment('小程序版本');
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
        Schema::dropIfExists('public_program_config');
    }
};
