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
        Schema::create('goods_cat', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('uniacid')->default(0)->comment('店铺id');
            $table->integer('sort')->default(0)->comment('排序');
            $table->integer('labelId')->default(0)->comment('分类标签Id');
            $table->string('name', 50)->default('')->comment('标签名称');
            $table->string('logo')->nullable()->comment('logo');
            $table->integer('isMust')->default(0)->comment('是否必须');
            $table->timestamps();
            $table->string('notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('goods_cat');
    }
};
