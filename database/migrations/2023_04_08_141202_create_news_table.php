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
        Schema::create('news', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('sort')->default(1)->comment('排序');
            $table->integer('type')->default(1)->comment('1图片分类');
            $table->string('title', 50)->default('')->comment('分类名称');
            $table->text('content')->comment('内容');
            $table->timestamps();
            $table->softDeletes();
            $table->string('subTitle')->nullable();
            $table->string('user')->nullable();
            $table->integer('state')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('news');
    }
};
