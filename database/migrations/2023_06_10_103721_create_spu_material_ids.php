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
        Schema::create('spu_materialIds', function (Blueprint $table) {
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->comment('标题')->index('index_uniacid');
            $table->integer('spuId')->comment('spuId')->index('index_spuId');
            $table->integer('materialId')->comment('material')->index('index_material');
            $table->integer('required')->default(0)->comment('1必选 0非必选');
            $table->integer('maxNum')->default(0)->comment('最多');
            $table->integer('astrict')->default(0)->comment('不限制 1 不限制');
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
        Schema::dropIfExists('spu_material_ids');
    }
};
