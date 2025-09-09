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
        Schema::dropIfExists('sign_in');
        Schema::dropIfExists('sign_list');
        Schema::create('sign_in', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->date('day')->nullable();
            $table->text('daily')->nullable()->comment("日常奖励");
            $table->text('plusRewards')->nullable()->comment("连续签到奖励");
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
        Schema::dropIfExists('sign');
    }
};
