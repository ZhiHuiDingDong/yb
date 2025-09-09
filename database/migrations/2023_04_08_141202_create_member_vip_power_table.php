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
        Schema::create('member_vip_power', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('sort')->default(0)->comment('排序');
            $table->string('icon')->nullable()->comment('图标');
            $table->string('name')->comment('名称');
            $table->string('showName')->comment('展示名称');
            $table->text('desc')->comment('简介');
            $table->integer('state')->default(1)->comment('状态0关闭1开启');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
            $table->integer('uniacid')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('member_vip_power');
    }
};
