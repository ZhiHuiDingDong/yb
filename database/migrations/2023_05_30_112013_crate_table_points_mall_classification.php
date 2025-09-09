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
        Schema::create('points_mall_classification', function (Blueprint $table) {
            $table->comment('积分商城商品分类表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('sort')->default(0)->comment('排序');
            $table->string('name')->nullable()->comment('商品分类名称')->index('index_name');
            $table->string('icon')->nullable()->comment('商品分类图片');
            $table->tinyInteger('display')->nullable()->comment('商品状态1启用2禁用');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('points_mall_classification');
    }
};
