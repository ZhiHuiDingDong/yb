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
        Schema::create('attr', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('uniacid')->default(0)->comment('店铺id');
            $table->integer('sort')->default(0)->comment('排序');
            $table->string('name', 50)->default('')->comment('标签名称');
            $table->text('value')->comment('属性值');
            $table->integer('multipleSwitch')->default(0)->comment('是否多选');
            $table->integer('mustSwitch')->default(0)->comment('是否必选');
            $table->string('desc', 50)->nullable()->comment('描述');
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
        Schema::dropIfExists('attr');
    }
};
