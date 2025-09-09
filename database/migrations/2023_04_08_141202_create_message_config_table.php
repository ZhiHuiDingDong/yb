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
        Schema::create('message_config', function (Blueprint $table) {
            $table->comment('');
            $table->string('type')->default('0')->comment('消息场景');
            $table->string('sendType')->default('')->comment('消息发送渠道');
            $table->integer('channel')->default(0)->comment('0系统1用户2商户3帖子');
            $table->softDeletes();
            $table->timestamps();
            $table->string('title')->comment('模板标题');
            $table->string('keyword')->nullable()->comment('关键字');
            $table->integer('tid')->default(0);
            $table->integer('id', true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('message_config');
    }
};
