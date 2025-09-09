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
        Schema::create('pay_log', function (Blueprint $table) {
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->default(0)->index('uniacid');
            $table->integer('storeId')->default(0)->index('storeId');
            $table->string('orderSn')->nullable()->index('orderSn');
            $table->string('paySn')->nullable()->index('paySn');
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
        Schema::dropIfExists('table_pay_log');
    }
};
