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
        Schema::create('table_reserve_order', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('storeId')->default(0)->index('index_storeId');
            $table->integer('typeId')->default(0);
            $table->integer('areaId')->default(0);
            $table->integer('state')->default(1);
            $table->string('orderSn')->nullable();
            $table->string('notes')->nullable();
            $table->string('person')->nullable();
            $table->string('mobile')->nullable();
            $table->integer('num')->default(1);
            $table->integer('score')->default(1);
            $table->decimal('money', 10, 2)->default(0);
            $table->decimal('sellMoney', 10, 2)->default(0);
            $table->string('contact')->nullable();
            $table->timestamp('appointmentTime')->nullable();
            $table->timestamp('reserveTime')->nullable();
            $table->timestamp('expiredTime')->nullable();
            $table->timestamp('payTime')->nullable();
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
