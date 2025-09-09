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
        Schema::create('setmeal_goods_ids', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('spuId')->default(0)->index('index_spuId');
            $table->integer('goodsId')->default(0)->index('index_goodsId');
            $table->integer('sort')->default(0)->index('index_sort');
            $table->integer('setmealGoodsId')->default(0)->index('index_setmealGoodsId');
            $table->string('name')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('addPrice', 10, 2)->default(0);
            $table->string('specMd5')->nullable()->index('index_specMd5');
            $table->string('logo')->nullable();
            $table->integer('isDefault')->default(0);
            $table->integer('num')->default(0);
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
        Schema::dropIfExists('spu_setmeal_goods_ids');
    }
};
