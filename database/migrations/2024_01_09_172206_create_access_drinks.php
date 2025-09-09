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
        Schema::create('drinks', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('sort')->default(0);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('storeId')->default(0)->index('index_storeId');
            $table->string('name')->nullable();
            $table->string('logo')->nullable();
            $table->string('unit')->nullable();
            $table->integer('day')->default(0);
            $table->string('desc')->nullable();
            $table->integer('state')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('drinks_order', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('storeId')->default(0)->index('index_storeId');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('drinksId')->default(0)->index('index_drinksId');
            $table->integer('num')->default(0);
            $table->integer('state')->default(1);
            $table->string('contacts')->default();
            $table->string('mobile')->default();
            $table->timestamp('expiredTime')->nullable();
            $table->string('notes')->nullable();
            $table->string('orderSn')->nullable();
            $table->integer('score')->default(0);
            $table->integer('adminId')->default(0);
            $table->integer('residue')->default(0);
            $table->timestamps();
        });

        Schema::create('drinks_log', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('storeId')->default(0)->index('index_storeId');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('drinksId')->default(0)->index('index_drinksId');
            $table->integer('drinksOrderId')->default(0)->index('index_drinksOrderId');
            $table->integer('num')->default(0);
            $table->integer('score')->default(0);
            $table->integer('adminId')->default(0);
            $table->integer('type')->default(0);
            $table->integer('state')->default(1);
            $table->string('notes')->nullable();
            $table->string('orderSn')->nullable();
            $table->integer('residue')->default(0);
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
        Schema::dropIfExists('access_drinks');
    }
};
