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
        Schema::create('tiktok_store_list', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('storeId')->default(0)->comment('门店id')->index('index_storeId');
            $table->string('poi_id')->comment('抖音门店id')->index('index_poiId');
            $table->string('poi_name')->comment('抖音门店名称')->index('index_poiName');
            $table->string('address')->comment('抖音门店地址');
            $table->string('latitude')->comment('抖音门店经度');
            $table->string('longitude')->comment('抖音门店纬度');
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
        Schema::dropIfExists('tiktok_store_list');
    }
};
