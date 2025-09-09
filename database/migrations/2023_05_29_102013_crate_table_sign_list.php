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
        Schema::create('sign_list', function (Blueprint $table) {
            $table->comment('日历签到表');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('userId')->default(0)->comment('用户id')->index('index_userId');
            $table->date('day')->nullable()->comment('签到时间');
            $table->timestamps();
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
        Schema::dropIfExists('sign_list');
    }
};
