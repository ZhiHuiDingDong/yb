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
        Schema::create('mini_tester', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->string('wechatid', 100)->nullable()->default('')->index('wechatid')->comment('微信号');
            $table->timestamps();
            $table->string('appid', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mini_tester');
    }
};
