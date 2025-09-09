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
        Schema::create('table', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('storeId')->default(0)->comment('门店id')->index('index_storeId');
            $table->integer('areaId')->default(0)->comment('门店id')->index('index_areaId');
            $table->integer('typeId')->default(0)->comment('门店id')->index('index_typeId');
            $table->string('name')->nullable()->comment('桌号')->index('index_name');
            $table->string('zjm')->nullable()->comment('助记码')->index('index_zjm');
            $table->timestamps();
        });

        Schema::create('table_type', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('storeId')->default(0)->comment('门店id')->index('index_storeId');
            $table->string('name')->nullable()->comment('类型名称')->index('index_name');
            $table->integer('max')->default(1)->comment('人数');
            $table->integer('min')->default(1)->comment('人数');
            $table->timestamps();
        });

        Schema::create('table_area', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('storeId')->default(0)->comment('门店id')->index('index_storeId');
            $table->string('name')->nullable()->comment('区域名称')->index('index_name');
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
        Schema::dropIfExists('table');
    }
};
