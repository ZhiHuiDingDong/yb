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
        Schema::create('admin_group', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('sort')->default(0)->comment('用户Id');
            $table->string('title', 50)->default('')->comment('类型:lite/wechat/ali/toutiao');
            $table->timestamps();
            $table->integer('service')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admin_group');
    }
};
