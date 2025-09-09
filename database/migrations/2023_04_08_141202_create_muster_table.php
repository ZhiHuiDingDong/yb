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
        Schema::create('muster', function (Blueprint $table) {
            $table->comment('');
            $table->increments('id');
            $table->string('musterName')->comment('平台套餐名称');
            $table->tinyInteger('musterType')->comment('到期时间1无限时间2自定义时间');
            $table->string('musterDay')->nullable()->comment('有效期/天');
            $table->string('plugStr')->nullable()->comment('插件权限');
            $table->string('status')->comment('是否开启1开启2关闭');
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
        Schema::dropIfExists('muster');
    }
};
