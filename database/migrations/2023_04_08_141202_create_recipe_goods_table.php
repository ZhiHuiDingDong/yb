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
        Schema::create('recipe_goods', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('uniacid')->default(0)->comment('店铺id');
            $table->integer('recipeId')->default(0)->comment('模板id');
            $table->integer('spuId')->default(0)->comment('商品ID');
            $table->timestamps();
            $table->integer('state')->default(1);
            $table->integer('type')->default(1)->comment('1外卖2店内');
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
        Schema::dropIfExists('recipe_goods');
    }
};
