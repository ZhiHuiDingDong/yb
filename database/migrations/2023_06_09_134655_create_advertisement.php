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
        Schema::create('advertisement', function (Blueprint $table) {
            $table->comment('店铺公告店铺广告位系统教程');
            $table->integer('id', true)->comment('id');
            $table->integer('sort')->default(0)->comment('排序');
            $table->string('title')->comment('标题')->index('index_title');
            $table->integer('material_type')->default(1)->comment('1店铺公告2店铺广告位3系统教程');
            $table->integer('display')->default(1)->comment('1显示2不显示');
            $table->string('subTitle')->comment('副标题');
            $table->text('content')->comment('内容');
            $table->string('icon')->comment('图片');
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
        Schema::dropIfExists('advertisement');
    }
};
