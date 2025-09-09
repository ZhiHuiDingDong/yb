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
        Schema::create('take_screen', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->index('index_uniacid');
            $table->string('orderSn')->index('index_orderSn');
            $table->integer('storeId')->index('index_storeId');
            $table->integer('state')->index('index_state');
            $table->string('pickNo')->nullable();
            $table->integer('packaging')->default(0);
            $table->timestamp('orderTime')->nullable();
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
        Schema::dropIfExists('take_screen');
    }
};
