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
        Schema::create('shop_helpers', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->string('name')->comment('优惠类型');
            $table->integer('sort')->default(0);
            $table->integer('state')->default(1);
            $table->text('body')->comment('优惠类型');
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
        Schema::dropIfExists('shop_helpers');
    }
};
