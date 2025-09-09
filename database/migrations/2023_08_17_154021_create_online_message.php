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
        Schema::create('online_message', function (Blueprint $table) {
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->comment('uniacid')->index('index_uniacid');
            $table->integer('storeId')->comment('storeId')->index('index_storeId');
            $table->integer('channel')->comment('频道')->index('index_channel');
            $table->integer('scene')->comment('类型')->index('index_scene');
            $table->string('orderSn')->comment('订单编号')->index('index_orderSn');
            $table->string('title')->comment('标题');
            $table->text('body')->comment('标题');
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
        Schema::dropIfExists('online_message');
    }
};
