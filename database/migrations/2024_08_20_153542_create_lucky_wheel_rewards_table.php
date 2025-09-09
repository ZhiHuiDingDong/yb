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
        Schema::create('lucky_wheel_rewards', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->unsigned();
            $table->tinyInteger('type')->unsigned()->comment("1:实物，2:优惠券");
            $table->integer('couponId')->nullable();
            $table->string('name')->nullable();
            $table->string('pic')->nullable();
            $table->integer('count')->unsigned()->default(0);
            $table->integer('probability')->unsigned()->default(0);
            $table->integer('stock')->unsigned()->default(0);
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
        Schema::dropIfExists('luck_wheel_rewards');
    }
};
