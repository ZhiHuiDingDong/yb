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
        Schema::create('voice_message', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('sort');
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->string('name')->nullable()->comment("语音类型");
            $table->string('type', 50)->nullable()->comment("语音类型");
            $table->string('num', 50)->nullable()->comment("提示次数");
            $table->integer('voicType')->default(0)->comment("语音类型");
            $table->string('baseUrl')->nullable()->comment("默认语音url");
            $table->string('url')->nullable()->comment("自定义url");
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
        Schema::dropIfExists('voice_message');
    }
};
