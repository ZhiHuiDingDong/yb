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
        Schema::create('core_category', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->string('sort')->default('')->comment('排序');
            $table->integer('item')->default(1)->comment('1图片分类');
            $table->string('name', 50)->default('')->comment('分类名称');
            $table->string('icon')->default('')->comment('分类图片');
            $table->integer('uniacid')->default(0)->index('uniacidIndex')->comment('平台ID');
            $table->integer('shopId')->default(0)->index('shopIdIndex')->comment('商户ID');
            $table->dateTime('deleteAt')->nullable()->comment('删除时间');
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
        Schema::dropIfExists('core_category');
    }
};
