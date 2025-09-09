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
        Schema::create('setmeal_goods', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name')->nullable();
            $table->integer('type')->default(1);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('spuId')->default(0)->index('index_spuId');
            $table->integer('sort')->default(0)->index('index_sort');
            $table->integer('select')->default(0);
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
        Schema::dropIfExists('spu_setmeal_goods');
    }
};
