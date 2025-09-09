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
        Schema::create('drag', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->string('title')->nullable();
            $table->integer('uniacid')->default(0);
            $table->string('type', 50)->nullable();
            $table->longText('data')->nullable();
            $table->timestamps();
            $table->integer('appType')->default(0)->comment('装修渠道');
            $table->boolean('channel')->default(true)->comment('1小程序2公众号');
            $table->integer('state')->default(0);
            $table->timestamp('releaseTime')->nullable()->comment('发布时间');
            $table->string('notes')->nullable()->comment('备注');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('drag');
    }
};
