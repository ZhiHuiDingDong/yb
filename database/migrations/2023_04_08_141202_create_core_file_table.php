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
        Schema::create('core_file', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('shopId')->default(0)->comment('门店Id');
            $table->string('categoryId')->default('')->comment('图片分类ID');
            $table->string('url')->default('')->comment('图片地址');
            $table->string('uniacid', 100)->default('')->index('uniacidIndex')->comment('平台ID');
            $table->dateTime('deleteAt')->nullable()->comment('删除时间');
            $table->string('name')->comment('图片名称');
            $table->string('fileType', 50)->default('1')->comment('图片类型');
            $table->timestamps();
            $table->integer('fileSize')->default(0);
            $table->integer('channel')->default(0)->comment('上传渠道0本地1七牛2阿里3腾讯4ftp');
            $table->string('path')->nullable();
            $table->string('domain')->nullable();
            $table->integer('width')->default(0);
            $table->integer('height')->default(0);
            $table->boolean('material_type')->nullable()->default(true)->comment('素材类型1图片2音频3视频4回收站');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('core_file');
    }
};
