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
        Schema::create('sms_combo', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true)->comment('id');
            $table->integer('sort')->default(0)->comment('排序');
            $table->integer('num')->default(0)->comment('短信条数');
            $table->double('price', 10, 2)->default(0)->comment('价格');
            $table->double('linePrice', 10, 2)->default(0)->comment('划线价');
            $table->integer('state')->default(0)->comment('状态0下架1上架');
            $table->timestamp('created_at')->useCurrent()->comment('创建时间');
            $table->timestamp('updated_at')->useCurrent()->comment('更新时间');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sms_combo');
    }
};
