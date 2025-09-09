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
        Schema::create('open_wechat_token', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->string('authorizer_appid', 50)->default('')->unique('authorizer_appid')->comment('授权小程序id');
            $table->string('authorizer_access_token')->default('')->comment('授权小程序access_token');
            $table->string('authorizer_refresh_token')->default('')->comment('授权小程序refresh_token');
            $table->string('version')->default('')->comment('授权小程序上传版本');
            $table->integer('expires_time')->default(0)->comment('授权小程序过期时间');
            $table->integer('uniacid')->default(0)->comment('授权平台');
            $table->text('data')->comment('data');
            $table->timestamps();
            $table->string('user_name')->comment('原始id');
            $table->string('type', 20);
            $table->string('open_appid', 100)->nullable();
            $table->text('func_info')->nullable();
            $table->text('miniData')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('open_wechat_token');
    }
};
