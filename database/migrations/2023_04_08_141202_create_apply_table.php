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
        Schema::create('apply', function (Blueprint $table) {
            $table->comment('');
            $table->increments('id');
            $table->string('applyName', 50)->comment('平台名称');
            $table->string('applyImage')->comment('平台图片');
            $table->string('musterId')->comment('平台套餐ID');
            $table->tinyInteger('applyType')->nullable()->comment('平台类型');
            $table->integer('createCount')->nullable()->comment('可创建门店数量');
            $table->dateTime('startTime')->nullable()->comment('有效时间开始时间');
            $table->dateTime('endTime')->nullable()->comment('有效时间结束时间');
            $table->tinyInteger('status')->default(1)->comment('状态6待审核1正常2拉黑3已过期4删除5审核不通过');
            $table->text('plugStr')->comment('插件ID组合');
            $table->tinyInteger('timeType')->default(1)->comment('有效时间类型1无限2自定义时间');
            $table->timestamps();
            $table->softDeletes();
            $table->integer('createUserId')->nullable()->comment('创建人');
            $table->integer('attachmentType')->nullable()->default(0)->comment('附件存储类型0:平台,1本地,2阿里云oss,3七牛云，4腾讯云');
            $table->string('notes')->nullable()->comment('备注');
            $table->integer('plugType')->default(1)->comment('插件类型');
            $table->integer('sort')->default(0)->comment('排序');
            $table->integer('day')->default(0)->comment('有效天数');
            $table->integer('adminId')->default(0);
            $table->string('address')->nullable();
            $table->text('attachmentData')->comment('存储设置内容');
            $table->integer('copyrightSwitch')->default(0);
            $table->text('copyright')->nullable();
            $table->integer('type')->default(0);
            $table->text('smsSign')->nullable()->comment('短信签名配置');
            $table->integer('storeNum')->default(0);
            $table->integer('storeNumInfinite')->default(0);
            $table->integer('payChange')->default(0);
            $table->text('deliveryChannel')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('apply');
    }
};
