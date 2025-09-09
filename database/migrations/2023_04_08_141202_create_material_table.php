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
        Schema::create('material', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('sort')->default(0)->comment('排序');
            $table->integer('uniacid')->default(0)->comment('平台Id');
            $table->string('name')->default('')->comment('加料商品名称');
            $table->string('sn')->default('')->comment('加料商品编码');
            $table->string('image')->nullable()->comment('加料商品图片');
            $table->decimal('price')->nullable()->comment('价格');
            $table->integer('inventory')->default(0)->comment('库存');
            $table->integer('autoReplenish')->default(0)->comment('自动补充库存');
            $table->timestamps();
            $table->integer('state')->default(1)->comment('状态 1启用0禁用');
            $table->integer('catId')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('material');
    }
};
