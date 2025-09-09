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
        if (Schema::hasTable('ad')) {
            Schema::dropIfExists('ad');
        }
        Schema::create('ad', function (Blueprint $table) {
            $table->comment('广告');
            $table->bigIncrements('id');
            $table->integer('uniacid')->default(0)->comment('店铺id');
            $table->integer('sort')->default(0)->comment('排序');
            $table->string('name', 50)->default('')->comment('标签名称');
            $table->timestamp('startTime')->nullable()->comment('广告开始时间');
            $table->timestamp('endTime')->nullable()->comment('广告结束时间');
            $table->integer('type')->default(1)->comment('1弹窗2banner图');
            $table->integer('location')->default(1)->comment('1首页2点单3个人中心4支付成功');
            $table->text('data')->comment('广告内容');
            $table->integer('storeType')->default(1)->comment('适用门店');
            $table->text('storeId')->comment('门店id');
            $table->timestamps();
            $table->softDeletes();
            $table->integer('userType')->default(1)->comment('用户类型1全部用户2新用户3游客');
            $table->integer('countType')->default(1)->comment('1天 2广告期间');
            $table->integer('count')->default(0)->comment('次数');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ad');
    }
};
