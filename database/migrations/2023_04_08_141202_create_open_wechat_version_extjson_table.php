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
        Schema::create('open_wechat_version_extjson', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->string('version')->default('')->comment('版本');
            $table->text('extJson')->comment('版本:0无插件版，1直播版');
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
        Schema::dropIfExists('open_wechat_version_extjson');
    }
};
