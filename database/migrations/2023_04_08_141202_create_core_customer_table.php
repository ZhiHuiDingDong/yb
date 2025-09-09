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
        Schema::create('core_customer', function (Blueprint $table) {
            $table->comment('');
            $table->unsignedBigInteger('id')->primary();
            $table->integer('sort')->default(0)->comment('排序');
            $table->string('userName')->default('')->comment('客服姓名');
            $table->string('contact_information', 30)->default('')->comment('客服联系方式');
            $table->string('qq', 30)->default('')->comment('客服qq');
            $table->string('wechat_qrcode')->default('')->comment('客服微信二维码');
            $table->integer('state')->default(1)->comment('1正常2禁用');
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
        Schema::dropIfExists('core_customer');
    }
};
