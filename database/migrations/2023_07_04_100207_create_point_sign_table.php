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
        if(!Schema::hasTable('point_sign')){
            Schema::create('point_sign', function (Blueprint $table) {
                $table->comment('积分签到');
                $table->integer('id', true);
                $table->tinyInteger('sign_switch')->default(1);
                $table->tinyInteger('give_switch')->default(1);
                $table->tinyInteger('coupon_switch')->default(2);
                $table->integer('uniacid')->index('index_uniacid');
                $table->text('coupons')->nullable();
                $table->tinyInteger('balance_switch')->default(2);
                $table->decimal('balance',10,2)->default(0)->nullable();
                $table->tinyInteger('point_switch')->default(2);
                $table->integer('point')->default(0)->nullable();
                $table->tinyInteger('continuous_switch')->default(2);
                $table->text('continuous_data')->nullable();
                $table->tinyInteger('sign_rule')->default(1);
                $table->text('sign_details')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('point_sign');
    }
};
