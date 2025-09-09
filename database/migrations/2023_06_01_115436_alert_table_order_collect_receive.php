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
        Schema::create('order_collect_receive', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('collectId')->default(0)->index('index_collectId');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('orderId')->default(0)->index('index_orderId');
            $table->integer('integral')->default(0);
            $table->decimal('balance', 10, 2)->default(0);
            $table->text('couponGive');
            $table->integer('couponCount')->default(0);
            $table->integer('isset')->default(0);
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
        //
    }
};
