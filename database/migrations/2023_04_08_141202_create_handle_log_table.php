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
        Schema::create('handle_log', function (Blueprint $table) {
            $table->comment('');
            $table->increments('id');
            $table->unsignedInteger('userId')->nullable()->index('userIndex')->comment('操作用户ID');
            $table->string('username')->nullable()->index()->comment('操作用户名');
            $table->string('route')->comment('请求的路由地址');
            $table->text('input')->comment('提交的请求参数');
            $table->string('method')->comment('请求方式');
            $table->string('ip')->comment('请求的IP地址');
            $table->tinyInteger('type')->default(1)->comment('1登录2操作');
            $table->integer('uniacid')->default(0)->comment('平台ID');
            $table->timestamp('created_at')->nullable()->index('createdAtIndex');
            $table->timestamp('updated_at')->nullable();
            $table->string('channel', 20);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('handle_log');
    }
};
