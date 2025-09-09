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
        Schema::create('setmeal', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('state')->default(0)->comment('状态:上架/下架');
            $table->integer('sort')->default(0)->comment('排序');
            $table->string('title', 50)->default('')->comment('标题');
            $table->string('subtitle', 50)->default('副标题');
            $table->string('desc', 50)->nullable()->comment('套餐简介');
            $table->integer('marketingTagSwitch')->default(0)->comment('营销标签开启/关闭');
            $table->string('marketingTag')->nullable()->default('')->comment('营销标签');
            $table->integer('styleSwitch')->default(0)->comment('营销标签开启/关闭');
            $table->string('style')->default('')->comment('营销标签');
            $table->integer('prolongSwitch')->default(0)->comment('续费开关');
            $table->text('prolong')->comment('续费套餐');
            $table->integer('soldOutSwitch')->default(0)->comment('下架后是否能续费');
            $table->text('package')->comment('套餐权益');
            $table->softDeletes();
            $table->timestamps();
            $table->text('money')->comment('套餐价格');
            $table->integer('type')->default(1)->comment('套餐类型:1付费/0体验');
            $table->integer('day')->default(0);
            $table->integer('smsNum')->default(0)->comment('名称');
            $table->integer('storeNum')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('setmeal');
    }
};
