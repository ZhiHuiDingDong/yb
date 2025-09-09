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
        Schema::create('wechat_attachment', function (Blueprint $table) {
            $table->comment('');
            $table->increments('id');
            $table->unsignedInteger('uniacid')->nullable()->default(0)->comment('商户id')->index('index_uniacid');
            $table->string('file_name', 150)->nullable()->default('')->comment('文件原始名');
            $table->string('media_type', 15)->nullable()->default('')->comment('类别');
            $table->string('media_id', 200)->nullable()->default('')->comment('微信资源ID');
            $table->string('media_url', 5000)->nullable()->default('')->comment('资源Url');
            $table->string('description', 200)->nullable()->default('')->comment('视频描述');
            $table->string('is_temporary', 10)->nullable()->default('')->comment('类型[临时:tmp永久:perm]');
            $table->tinyInteger('link_type')->nullable()->default(1)->comment('1微信2本地');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('wechat_attachment');
    }
};
